<?php

namespace App\Services;

use App\Models\Product;
use App\Models\ProductScore;
use App\Models\ProductAttributeScore;
use Illuminate\Support\Facades\DB;

class ProductScoringService
{
    /**
     * Create a new class instance.
     */
    public function __construct()
    {
        //
    }

    public function calculate(Product $product): ProductScore
    {
        return DB::transaction(function () use ($product) {

            $product->load([
                'attributeValues',
                'category.categoryAttributes.attribute.group',
                'category.categoryAttributes.score',
            ]);

            $attributes = $product->category
                ->categoryAttributes
                ->where('is_scoring', true);

            $totalWeightedScore = 0;
            $totalWeight = 0;

            $groupTotals = [];
            $scoredCount = 0;
            $totalCount = $attributes->count();

            foreach ($attributes as $categoryAttribute) {

                $config = $categoryAttribute->score;

                if (!$config) {
                    continue;
                }

                $attributeValue = $product->attributeValues
                    ->firstWhere('attribute_id', $categoryAttribute->attribute_id);

                if (
                    !$attributeValue || $attributeValue->value === null
                    || $attributeValue->value === ''
                ) {
                    continue;
                }

                $calculatedScore = $this->calculateAttribute(
                    $attributeValue->value,
                    $config->scoring_method,
                    $config->scoring_config ?? [],
                    $config->higher_is_better
                );

                if ($calculatedScore === null) {
                    continue;
                }

                $savedScore = ProductAttributeScore::firstOrNew([
                    'product_id' => $product->id,
                    'category_attribute_id' => $categoryAttribute->id,
                ]);

                $savedScore->calculated_score = $calculatedScore;

                // Jangan menimpa override manual admin.
                $savedScore->final_score = $savedScore->is_manual
                    ? $savedScore->manual_score
                    : $calculatedScore;

                $savedScore->save();

                if ($savedScore->final_score === null) {
                    continue;
                }

                $score = (float) $savedScore->final_score;
                $weight = (float) $config->weight;

                $totalWeightedScore += $score * $weight;
                $totalWeight += $weight;

                $group = $categoryAttribute->attribute->group;

                $groupId = $group?->id ?? 'ungrouped';

                if (!isset($groupTotals[$groupId])) {
                    $groupTotals[$groupId] = [
                        'name' => $group?->name ?? 'Other',
                        'total' => 0,
                        'weight' => 0,
                    ];
                }

                $groupTotals[$groupId]['total'] += $score * $weight;
                $groupTotals[$groupId]['weight'] += $weight;

                $scoredCount++;
            }

            $groupScores = [];

            foreach ($groupTotals as $id => $group) {
                if ($group['weight'] > 0) {
                    $groupScores[$id] = [
                        'name' => $group['name'],
                        'score' => round(
                            $group['total'] / $group['weight'],
                            2
                        ),
                    ];
                }
            }

            return ProductScore::updateOrCreate(
                ['product_id' => $product->id],
                [
                    'overall_score' => $totalWeight > 0
                        ? round($totalWeightedScore / $totalWeight, 2)
                        : null,

                    'group_scores' => $groupScores,
                    'scored_attributes' => $scoredCount,
                    'total_attributes' => $totalCount,
                    'calculated_at' => now(),
                ]
            );
        });
    }

    protected function calculateAttribute(
        $value,
        string $method,
        array $config,
        bool $higherIsBetter
    ): ?float {

        $value = is_numeric($value)
            ? (float) $value
            : $value;

        $score = match ($method) {

            'range' => $this->rangeScore(
                $value,
                $config,
                $higherIsBetter
            ),

            'threshold' => $this->thresholdScore(
                $value,
                $config,
                $higherIsBetter
            ),

            'options' => $this->optionScore(
                $value,
                $config
            ),

            'boolean' => $this->booleanScore(
                $value,
                $config,
                $higherIsBetter
            ),

            // Manual tidak menghasilkan skor otomatis.
            'manual' => null,

            default => null,
        };

        return $score === null
            ? null
            : round(max(0, min(100, $score)), 2);
    }

    protected function rangeScore(
        $value,
        array $config,
        bool $higherIsBetter
    ): ?float {

        if (!is_numeric($value)) {
            return null;
        }

        $min = $config['min'] ?? null;
        $max = $config['max'] ?? null;

        if (!is_numeric($min) || !is_numeric($max) || $max <= $min) {
            return null;
        }

        $ratio = ((float) $value - $min) / ($max - $min);

        if (!$higherIsBetter) {
            $ratio = 1 - $ratio;
        }

        return max(0, min(100, $ratio * 100));
    }

    protected function thresholdScore(
        $value,
        array $config,
        bool $higherIsBetter
    ): ?float {

        if (!is_numeric($value)) {
            return null;
        }

        $thresholds = $config['thresholds'] ?? [];

        if (empty($thresholds)) {
            return null;
        }

        usort(
            $thresholds,
            fn($a, $b) =>
            $a['value'] <=> $b['value']
        );

        $selected = null;

        foreach ($thresholds as $threshold) {

            if (!isset($threshold['value'], $threshold['score'])) {
                continue;
            }

            $matched = $higherIsBetter
                ? $value >= $threshold['value']
                : $value <= $threshold['value'];

            if ($matched) {
                if (
                    $selected === null ||
                    ($higherIsBetter
                        ? $threshold['value'] > $selected['value']
                        : $threshold['value'] < $selected['value'])
                ) {
                    $selected = $threshold;
                }
            }
        }

        return $selected === null
            ? null
            : (float) $selected['score'];
    }

    protected function optionScore(
        $value,
        array $config
    ): ?float {

        foreach ($config['options'] ?? [] as $option) {
            if (
                isset($option['value'], $option['score']) &&
                (string) $option['value'] === (string) $value
            ) {
                return (float) $option['score'];
            }
        }

        return null;
    }

    protected function booleanScore(
        $value,
        array $config,
        bool $higherIsBetter
    ): ?float {

        $true = in_array($value, [true, 1, '1', 'true'], true);

        $false = in_array($value, [false, 0, '0', 'false'], true);

        if (!$true && !$false) {
            return null;
        }

        $positive = $config['positive_score'] ?? 100;
        $negative = $config['negative_score'] ?? 0;

        $score = $true ? $positive : $negative;

        return $higherIsBetter
            ? $score
            : 100 - $score;
    }
}
