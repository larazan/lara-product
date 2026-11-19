<?php

namespace Database\Seeders;

use App\Models\Plan;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class PlanSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //
        $plans = [
            [
                'name' => '3 Month',
                'description' => 'Unlock all premium quizzes, analytics, and advanced features for 3 Month',
                'slug' => '3-month',
                'price' => 60000,
                'discount' => 0,
                'duration_days' => 90,
                'features' => [
                    'Basic Quiz',
                    'Limited Access',
                ],
                'is_active' => true,
                'sort_order' => 1,
            ],
            [
                'name' => '6 Month',
                'description' => 'Unlock all premium quizzes, analytics, and advanced features for 6 Month',
                'slug' => '6-month',
                'price' => 90000,
                'discount' => 10,
                'duration_days' => 180,
                'features' => [
                    'Unlimited Quiz',
                    'Analytics',
                    'Priority Support',
                ],
                'is_active' => true,
                'sort_order' => 2,
            ],
            [
                'name' => '12 Month',
                'description' => 'Unlock all premium quizzes, analytics, and advanced features for 12 Month',
                'slug' => '12-month',
                'price' => 150000,
                'discount' => 20,
                'duration_days' => 360,
                'features' => [
                    'All Features',
                    'Advanced Analytics',
                    'Dedicated Support',
                ],
                'is_active' => true,
                'sort_order' => 3,
            ],
        ];

        foreach ($plans as $plan) {
            Plan::updateOrCreate(
                ['slug' => $plan['slug']],
                $plan
            );
        }
    }
}
