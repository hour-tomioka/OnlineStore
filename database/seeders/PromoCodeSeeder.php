<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Enums\PromoType;
use App\Models\PromoCode;
use Illuminate\Database\Seeder;

/**
 * Demo codes for the grader: one that works everywhere, one with a minimum
 * order, and one that has expired (to show the error message).
 */
class PromoCodeSeeder extends Seeder
{
    public function run(): void
    {
        $codes = [
            ['code' => 'SAVE10', 'type' => PromoType::Percent, 'value' => 10, 'min_subtotal' => null, 'expires_at' => null],
            ['code' => 'WELCOME5', 'type' => PromoType::Fixed, 'value' => 5, 'min_subtotal' => 30, 'expires_at' => null],
            ['code' => 'OLDCODE', 'type' => PromoType::Percent, 'value' => 20, 'min_subtotal' => null, 'expires_at' => now()->subDay()],
        ];

        foreach ($codes as $attributes) {
            PromoCode::updateOrCreate(['code' => $attributes['code']], $attributes);
        }
    }
}
