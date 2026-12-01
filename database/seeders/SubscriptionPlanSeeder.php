<?php

namespace Database\Seeders;

use App\Models\SubscriptionPlan;
use Illuminate\Database\Seeder;

class SubscriptionPlanSeeder extends Seeder
{
    public function run(): void
    {
        $plans = [
            ['code' => 'starter', 'name' => 'Starter', 'monthly_price' => 0, 'annual_price' => 0, 'trial_days' => 14, 'max_outlets' => 1, 'max_users' => 3, 'max_products' => 500, 'max_transactions' => null, 'features' => ['pos' => true, 'basic_reports' => true]],
            ['code' => 'growth', 'name' => 'Growth', 'monthly_price' => 199000, 'annual_price' => 1990000, 'trial_days' => 14, 'max_outlets' => 3, 'max_users' => 15, 'max_products' => 5000, 'max_transactions' => null, 'features' => ['pos' => true, 'basic_reports' => true, 'inventory' => true, 'purchasing' => true, 'advanced_reports' => true]],
            ['code' => 'business', 'name' => 'Business', 'monthly_price' => 499000, 'annual_price' => 4990000, 'trial_days' => 14, 'max_outlets' => 20, 'max_users' => 100, 'max_products' => null, 'max_transactions' => null, 'features' => ['pos' => true, 'basic_reports' => true, 'inventory' => true, 'purchasing' => true, 'advanced_reports' => true, 'multi_outlet' => true]],
        ];

        foreach ($plans as $plan) {
            SubscriptionPlan::updateOrCreate(['code' => $plan['code']], [...$plan, 'status' => 'active', 'is_visible' => true]);
        }
    }
}
