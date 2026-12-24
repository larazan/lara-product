<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Label;
use App\Models\CategoryLabel;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CategoryLabelSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //
        DB::transaction(function () {

            /*
            |--------------------------------------------------------------------------
            | Category Label Configuration
            |--------------------------------------------------------------------------
            |
            | Format:
            | category_slug => [
            |     ['label' => 'label-slug', 'required' => false],
            | ]
            |
            */

            $configurations = [

                // -------------------------------------------------
                // COSMETICS
                // -------------------------------------------------

                'beauty-personal-care' => [
                    ['label' => 'halal-certified'],
                    ['label' => 'vegan'],
                    ['label' => 'cruelty-free'],
                    ['label' => 'dermatologically-tested'],
                    ['label' => 'hypoallergenic'],
                    ['label' => 'non-comedogenic'],
                    ['label' => 'alcohol-free'],
                    ['label' => 'pregnancy-warning'],
                    ['label' => 'allergen-warning'],
                    ['label' => 'keep-out-of-reach-of-children'],
                ],

                // -------------------------------------------------
                // FOOD
                // -------------------------------------------------

                'grocery-gourmet-food-beverage' => [
                    ['label' => 'halal-certified'],
                    ['label' => 'kosher-certified'],
                    ['label' => 'organic'],
                    ['label' => 'non-gmo'],
                    ['label' => 'gluten-free'],
                    ['label' => 'lactose-free'],
                    ['label' => 'sugar-free'],
                    ['label' => 'no-added-sugar'],
                    ['label' => 'preservative-free'],
                    ['label' => 'artificial-color-free'],
                    ['label' => 'artificial-flavor-free'],
                    ['label' => 'allergen-warning', 'required' => true],
                    ['label' => 'keep-out-of-reach-of-children'],
                ],

                // -------------------------------------------------
                // BEVERAGES
                // -------------------------------------------------

                // 'beverages' => [
                //     ['label' => 'halal-certified'],
                //     ['label' => 'organic'],
                //     ['label' => 'non-gmo'],
                //     ['label' => 'sugar-free'],
                //     ['label' => 'no-added-sugar'],
                //     ['label' => 'alcohol-free'],
                //     ['label' => 'non-alcoholic'],
                //     ['label' => 'low-alcohol'],
                //     ['label' => 'alcoholic-beverage'],
                //     ['label' => 'age-restricted'],
                //     ['label' => 'allergen-warning'],
                // ],

                // -------------------------------------------------
                // MEDICINES
                // -------------------------------------------------

                'health-household' => [
                    ['label' => 'regulatory-registration-required', 'required' => true],
                    ['label' => 'prescription-only'],
                    ['label' => 'otc'],
                    ['label' => 'controlled-substance'],
                    ['label' => 'narcotic'],
                    ['label' => 'psychotropic-substance'],
                    ['label' => 'antibiotic'],
                    ['label' => 'health-warning', 'required' => true],
                    ['label' => 'pregnancy-warning'],
                    ['label' => 'breastfeeding-warning'],
                    ['label' => 'allergen-warning'],
                    ['label' => 'drowsiness-warning'],
                    ['label' => 'drug-interaction-warning'],
                    ['label' => 'misuse-risk'],
                    ['label' => 'dependence-risk'],
                    ['label' => 'contraindication-warning'],
                    ['label' => 'professional-use-only'],
                    ['label' => 'external-use-only'],
                    ['label' => 'not-for-ingestion'],
                    ['label' => 'refrigeration-required'],
                    ['label' => 'keep-out-of-reach-of-children', 'required' => true],
                ],

                // -------------------------------------------------
                // ELECTRONICS
                // -------------------------------------------------

                'electronics-computers' => [
                    ['label' => 'energy-star-certified'],
                    ['label' => 'ce-marked'],
                    ['label' => 'recyclable'],
                    ['label' => 'battery-recycling-required'],
                    ['label' => 'electrical-shock-risk'],
                    ['label' => 'fire-hazard'],
                    ['label' => 'choking-hazard'],
                    ['label' => 'keep-away-from-heat'],
                ],

                // -------------------------------------------------
                // AUTOMOTIVE
                // -------------------------------------------------

                'automotive-powersports' => [
                    ['label' => 'ce-marked'],
                    ['label' => 'flammable-liquid'],
                    ['label' => 'flammable-gas'],
                    ['label' => 'pressurized-container'],
                    ['label' => 'corrosive'],
                    ['label' => 'toxic-substance'],
                    ['label' => 'environmental-hazard'],
                    ['label' => 'dangerous-goods'],
                ],

                // -------------------------------------------------
                // TOBACCO
                // -------------------------------------------------

                // 'tobacco' => [
                //     ['label' => 'tobacco-product', 'required' => true],
                //     ['label' => 'contains-nicotine'],
                //     ['label' => 'age-restricted', 'required' => true],
                //     ['label' => 'health-warning', 'required' => true],
                //     ['label' => 'not-for-children'],
                //     ['label' => 'addiction-risk'],
                // ],

                // -------------------------------------------------
                // HOUSEHOLD CHEMICALS
                // -------------------------------------------------

                'household-essentials' => [
                    ['label' => 'hazardous-material'],
                    ['label' => 'sds-required'],
                    ['label' => 'flammable-liquid'],
                    ['label' => 'corrosive'],
                    ['label' => 'toxic-substance'],
                    ['label' => 'irritant'],
                    ['label' => 'environmental-hazard'],
                    ['label' => 'do-not-mix-with-other-chemicals'],
                    ['label' => 'keep-out-of-reach-of-children', 'required' => true],
                    ['label' => 'special-disposal-required'],
                ],
            ];

            /*
            |--------------------------------------------------------------------------
            | Insert Category Labels
            |--------------------------------------------------------------------------
            */

            foreach ($configurations as $categorySlug => $items) {

                $category = Category::where('slug', $categorySlug)->first();

                if (!$category) {
                    $this->command?->warn(
                        "Category not found: {$categorySlug}"
                    );

                    continue;
                }

                foreach ($items as $index => $item) {

                    $label = Label::where('slug', $item['label'])->first();

                    if (!$label) {
                        $this->command?->warn(
                            "Label not found: {$item['label']}"
                        );

                        continue;
                    }

                    CategoryLabel::updateOrCreate(
                        [
                            'category_id' => $category->id,
                            'label_id' => $label->id,
                        ],
                        [
                            'is_required' => $item['required'] ?? false,
                            'is_active' => true,
                            'sort_order' => $index + 1,
                        ]
                    );
                }
            }
        });

        $this->command?->info(
            'Category labels seeded successfully.'
        );
    }
}
