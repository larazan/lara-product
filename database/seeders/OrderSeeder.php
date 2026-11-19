<?php

namespace Database\Seeders;

use App\Models\Order;
use App\Models\User;
use App\Models\Plan;
use App\Models\Subscription;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class OrderSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //
        $user = User::first();
        $plan = Plan::where('slug', '6-month')->first();

        if (!$user || !$plan) return;

        for ($i = 1; $i <= 5; $i++) {
            Order::create([
                'user_id' => $user->id,
                'plan_id' => $plan->id,
                'invoice_number' => 'INV-' . strtoupper(Str::random(10)),
                'amount' => $plan->price,
                'midtrans_order_id' => 'MID-' . strtoupper(Str::random(10)),
                'snap_token' => Str::random(40),
                'payment_type' => 'bank_transfer',
                'status' => 'paid',
                'paid_at' => now()->subDays(rand(1, 10)),
                'payload' => [
                    'dummy' => 'data'
                ],
            ]);
        }
    }
}
