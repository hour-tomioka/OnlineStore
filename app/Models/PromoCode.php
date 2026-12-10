<?php

declare(strict_types=1);

namespace App\Models;

use App\Enums\PromoType;
use Database\Factories\PromoCodeFactory;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Carbon;

/**
 * @property string $code
 * @property PromoType $type
 * @property string $value
 * @property string|null $min_subtotal
 * @property int|null $max_uses
 * @property int $used_count
 * @property Carbon|null $expires_at
 * @property bool $is_active
 */
class PromoCode extends Model
{
    /** @use HasFactory<PromoCodeFactory> */
    use HasFactory;

    /**
     * 'used_count' is NOT fillable: only checkout may increase it.
     *
     * @var list<string>
     */
    protected $fillable = [
        'code',
        'type',
        'value',
        'min_subtotal',
        'max_uses',
        'expires_at',
        'is_active',
    ];

    /**
     * Defaults for a new code, so they are correct before it is saved and reloaded.
     *
     * @var array<string, mixed>
     */
    protected $attributes = [
        'used_count' => 0,
        'is_active' => true,
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'type' => PromoType::class,
            'value' => 'decimal:2',
            'min_subtotal' => 'decimal:2',
            'max_uses' => 'integer',
            'used_count' => 'integer',
            'expires_at' => 'datetime',
            'is_active' => 'boolean',
        ];
    }

    /**
     * Codes are saved in uppercase, so "save10" and "SAVE10" are the same code.
     *
     * @return Attribute<string, string>
     */
    protected function code(): Attribute
    {
        return Attribute::make(
            set: fn (string $value): string => self::normalize($value),
        );
    }

    public static function normalize(string $code): string
    {
        return mb_strtoupper(trim($code));
    }

    public static function findByCode(string $code): ?self
    {
        return self::query()->where('code', self::normalize($code))->first();
    }

    /**
     * @return HasMany<Order, $this>
     */
    public function orders(): HasMany
    {
        return $this->hasMany(Order::class);
    }

    public function isUsableFor(float $subtotal): bool
    {
        return $this->rejectionReasonFor($subtotal) === null;
    }

    /**
     * Why this code can't be used for the given subtotal, or null when it can.
     */
    public function rejectionReasonFor(float $subtotal): ?string
    {
        return match (true) {
            ! $this->is_active => 'This code is no longer active.',
            $this->isExpired() => 'This code has expired.',
            $this->isUsedUp() => 'This code has reached its usage limit.',
            $this->min_subtotal !== null && $subtotal < (float) $this->min_subtotal => 'Minimum order is $'.number_format((float) $this->min_subtotal, 2).'.',
            default => null,
        };
    }

    /**
     * The money taken off: a percentage of the subtotal, or a fixed amount
     * that is never more than the subtotal (the total can't go below $0).
     */
    public function discountFor(float $subtotal): float
    {
        $discount = match ($this->type) {
            PromoType::Percent => $subtotal * (float) $this->value / 100,
            PromoType::Fixed => min((float) $this->value, $subtotal),
        };

        return round($discount, 2);
    }

    public function isExpired(): bool
    {
        return $this->expires_at !== null && $this->expires_at->isPast();
    }

    public function isUsedUp(): bool
    {
        return $this->max_uses !== null && $this->used_count >= $this->max_uses;
    }

    /**
     * Short text for the cart and admin, e.g. "−10%" or "−$5.00".
     */
    public function formattedValue(): string
    {
        return match ($this->type) {
            PromoType::Percent => '−'.rtrim(rtrim((string) $this->value, '0'), '.').'%',
            PromoType::Fixed => '−$'.number_format((float) $this->value, 2),
        };
    }
}
