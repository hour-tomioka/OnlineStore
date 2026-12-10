<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Enums\PromoType;
use App\Models\PromoCode;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<PromoCode>
 */
class PromoCodeFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'code' => fake()->unique()->bothify('PROMO####'),
            'type' => PromoType::Percent,
            'value' => 10,
            'min_subtotal' => null,
            'max_uses' => null,
            'expires_at' => null,
            'is_active' => true,
        ];
    }

    public function percent(float $value): static
    {
        return $this->state(fn (array $attributes): array => [
            'type' => PromoType::Percent,
            'value' => $value,
        ]);
    }

    public function fixed(float $value): static
    {
        return $this->state(fn (array $attributes): array => [
            'type' => PromoType::Fixed,
            'value' => $value,
        ]);
    }

    public function expired(): static
    {
        return $this->state(fn (array $attributes): array => [
            'expires_at' => now()->subDay(),
        ]);
    }

    public function inactive(): static
    {
        return $this->state(fn (array $attributes): array => [
            'is_active' => false,
        ]);
    }

    /**
     * A code that has been used as many times as it is allowed.
     */
    public function usedUp(int $maxUses = 1): static
    {
        return $this->state(fn (array $attributes): array => [
            'max_uses' => $maxUses,
        ])->afterCreating(function (PromoCode $promoCode) use ($maxUses): void {
            $promoCode->forceFill(['used_count' => $maxUses])->save();
        });
    }
}
