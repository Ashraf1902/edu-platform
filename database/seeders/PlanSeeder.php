<?php

namespace Database\Seeders;

use App\Models\Plan;
use Illuminate\Database\Seeder;

class PlanSeeder extends Seeder
{
    public function run(): void
    {
        $plans = [
            [
                'name' => 'شهري',
                'slug' => 'monthly',
                'price' => 199,
                'period_label' => 'شهر',
                'period_months' => 1,
                'discount_percent' => 0,
                'is_featured' => false,
                'order_index' => 1,
                'features' => ['وصول لجميع الدروس', 'اختبارات دورية', 'دعم فني عبر البريد'],
            ],
            [
                'name' => '3 أشهر',
                'slug' => 'quarterly',
                'price' => 499,
                'period_label' => '3 شهور',
                'period_months' => 3,
                'discount_percent' => 15,
                'is_featured' => true,
                'order_index' => 2,
                'features' => ['كل مزايا الشهري', 'خصم 15%', 'جلسات مباشرة'],
            ],
            [
                'name' => '6 أشهر',
                'slug' => 'semi-annual',
                'price' => 899,
                'period_label' => '6 شهور',
                'period_months' => 6,
                'discount_percent' => 25,
                'is_featured' => false,
                'order_index' => 3,
                'features' => ['كل ما سبق', 'خصم 25%', 'متابعة شخصية'],
            ],
            [
                'name' => 'سنوي',
                'slug' => 'annual',
                'price' => 1599,
                'period_label' => 'سنة',
                'period_months' => 12,
                'discount_percent' => 35,
                'is_featured' => false,
                'order_index' => 4,
                'features' => ['كل ما سبق', 'خصم 35%', 'شهادة معتمدة'],
            ],
        ];

        foreach ($plans as $plan) {
            Plan::create($plan);
        }
    }
}
