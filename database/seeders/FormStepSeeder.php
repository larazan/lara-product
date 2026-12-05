<?php

namespace Database\Seeders;

use App\Models\ProductFormStep;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Carbon\Carbon;

class FormStepSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //
        $data = [
            [
                'product_id' => 1,
                'step_key' => 'basic_info',
                'status' => 'completed',
                'completed_at' => Carbon::now(),
                'created_at' => Carbon::now(),
            ],
            [
                'product_id' => 2,
                'step_key' => 'basic_info',
                'status' => 'completed',
                'completed_at' => Carbon::now(),
                'created_at' => Carbon::now(),
            ],
            [
                'product_id' => 3,
                'step_key' => 'basic_info',
                'status' => 'completed',
                'completed_at' => Carbon::now(),
                'created_at' => Carbon::now(),
            ],
            [
                'product_id' => 4,
                'step_key' => 'basic_info',
                'status' => 'completed',
                'completed_at' => Carbon::now(),
                'created_at' => Carbon::now(),
            ],
        ];

        ProductFormStep::insert($data);
    }
}
