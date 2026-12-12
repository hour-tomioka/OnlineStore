<?php

declare(strict_types=1);

namespace App\Models;

use App\Enums\OrderStatus;
use Database\Factories\OrderFactory;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Order extends Model
{
    /** @use HasFactory<OrderFactory> */
    use HasFactory;

    /**
     * 'status' and 'user_id' are NOT fillable on purpose: a customer must not
     * be able to mark their own order as paid or place it for someone else.
     *
     * @var list<string>
     */
    protected $fillable = [
        'subtotal',
        'discount',
        'total',
        'shipping_name',
        'shipping_phone',
        'shipping_address',
    ];

    /**
     * @var array<string, mixed>
     */
    protected $attributes = [
        'status' => 'pending',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'status' => OrderStatus::class,
            'subtotal' => 'decimal:2',
            'discount' => 'decimal:2',
            'total' => 'decimal:2',
        ];
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * The promo code used for this order (null when none, or when the code was deleted later).
     *
     * @return BelongsTo<PromoCode, $this>
     */
    public function promoCode(): BelongsTo
    {
        return $this->belongsTo(PromoCode::class);
    }

    /**
     * @return HasMany<OrderItem, $this>
     */
    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    /**
     * @return BelongsToMany<Product, $this>
     */
    public function products(): BelongsToMany
    {
        return $this->belongsToMany(Product::class, 'order_items')
            ->withPivot(['quantity', 'unit_price'])
            ->withTimestamps();
    }

    /**
     * Admin search: an order number ("#000042" or "42") or the customer's name or email.
     *
     * @param  Builder<Order>  $query
     */
    #[Scope]
    protected function search(Builder $query, ?string $term): void
    {
        $term = trim((string) $term);

        if ($term === '') {
            return;
        }

        $like = '%'.addcslashes($term, '%_\\').'%';
        $number = ltrim($term, '#');

        $query->where(function (Builder $query) use ($like, $number): void {
            if ($number !== '' && ctype_digit($number)) {
                $query->whereKey((int) $number);
            }

            $query->orWhere('shipping_name', 'like', $like)
                ->orWhereHas('user', fn (Builder $user) => $user
                    ->where('name', 'like', $like)
                    ->orWhere('email', 'like', $like));
        });
    }

    /**
     * Orders with this status (no filter when null).
     *
     * @param  Builder<Order>  $query
     */
    #[Scope]
    protected function withStatus(Builder $query, ?OrderStatus $status): void
    {
        if ($status !== null) {
            $query->where('status', $status);
        }
    }

    /**
     * The number customers and admins see, e.g. "#000042".
     */
    public function number(): string
    {
        return '#'.str_pad((string) $this->id, 6, '0', STR_PAD_LEFT);
    }

    public function formattedTotal(): string
    {
        return '$'.number_format((float) $this->total, 2);
    }
}
