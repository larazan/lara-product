<?php

namespace Database\Seeders;

use App\Models\Order;
use App\Models\User;
use App\Models\Plan;
use App\Models\Subscription;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class SubscriptionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //
        $user = User::first();
        $plan = Plan::where('slug', '6-month')->first();
        $orders = Order::where('status', 'paid')->get();

        if (!$user || !$plan || $orders->isEmpty()) return;

        foreach ($orders as $order) {

            $start = now()->subDays(rand(1, 20));
            $end = (clone $start)->addDays($plan->duration_days);

            Subscription::create([
                'user_id' => $user->id,
                'plan_id' => $plan->id,
                'order_id' => $order->id,
                'status' => $end > now() ? 'active' : 'expired',
                'start_date' => $start,
                'end_date' => $end,
                'meta' => [
                    'seeded' => true
                ],
            ]);
        }
    }
}
