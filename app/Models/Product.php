<?php

declare(strict_types=1);

namespace App\Models;

use App\Enums\OrderStatus;
use Database\Factories\ProductFactory;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Product extends Model
{
    /** @use HasFactory<ProductFactory> */
    use HasFactory;

    /**
     * Stock at or below this number shows the amber "Only N left" badge.
     */
    public const int LOW_STOCK_THRESHOLD = 5;

    /**
     * Allowed ?sort= values for the shop. Anything else falls back to "newest".
     *
     * @var array<string, string>
     */
    public const array SORT_OPTIONS = [
        'newest' => 'Newest',
        'price_asc' => 'Price: low to high',
        'price_desc' => 'Price: high to low',
    ];

    /**
     * @var list<string>
     */
    protected $fillable = [
        'category_id',
        'name',
        'slug',
        'description',
        'price',
        'stock',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'price' => 'decimal:2',
            'stock' => 'integer',
        ];
    }

    /**
     * @return BelongsTo<Category, $this>
     */
    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    /**
     * @return HasMany<ProductImage, $this>
     */
    public function images(): HasMany
    {
        return $this->hasMany(ProductImage::class);
    }

    /**
     * @return HasOne<ProductImage, $this>
     */
    public function primaryImage(): HasOne
    {
        return $this->hasOne(ProductImage::class)->where('is_primary', true);
    }

    /**
     * @return HasMany<OrderItem, $this>
     */
    public function orderItems(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    /**
     * Products whose name contains the search text (no filter when empty).
     *
     * @param  Builder<Product>  $query
     */
    #[Scope]
    protected function search(Builder $query, ?string $term): void
    {
        $term = trim((string) $term);

        if ($term !== '') {
            $query->where('name', 'like', '%'.addcslashes($term, '%_\\').'%');
        }
    }

    /**
     * Products with 1 to LOW_STOCK_THRESHOLD items left.
     *
     * @param  Builder<Product>  $query
     */
    #[Scope]
    protected function lowStock(Builder $query): void
    {
        $query->whereBetween('stock', [1, self::LOW_STOCK_THRESHOLD]);
    }

    /**
     * @param  Builder<Product>  $query
     */
    #[Scope]
    protected function outOfStock(Builder $query): void
    {
        $query->where('stock', 0);
    }

    /**
     * Products in the category with this slug (no filter when empty).
     *
     * @param  Builder<Product>  $query
     */
    #[Scope]
    protected function inCategory(Builder $query, ?string $slug): void
    {
        if ($slug !== null && $slug !== '') {
            $query->whereHas('category', fn (Builder $category) => $category->where('slug', $slug));
        }
    }

    /**
     * Order by one of SORT_OPTIONS. Unknown values mean "newest", so the
     * user can never choose an arbitrary column to sort by.
     *
     * @param  Builder<Product>  $query
     */
    #[Scope]
    protected function sortBy(Builder $query, ?string $sort): void
    {
        match ($sort) {
            'price_asc' => $query->orderBy('price')->orderBy('id'),
            'price_desc' => $query->orderByDesc('price')->orderBy('id'),
            default => $query->latest()->orderByDesc('id'),
        };
    }

    /**
     * Products that have been sold, best seller first, with the units sold as
     * "units_sold". Cancelled orders don't count (same rule as the sales report).
     *
     * @param  Builder<Product>  $query
     */
    #[Scope]
    protected function bestSelling(Builder $query): void
    {
        $countedItems = fn (Builder $items): Builder => $items->whereHas(
            'order',
            fn (Builder $order): Builder => $order->where('status', '!=', OrderStatus::Cancelled),
        );

        $query->whereHas('orderItems', $countedItems)
            ->withSum(['orderItems as units_sold' => $countedItems], 'quantity')
            ->orderByDesc('units_sold')
            ->orderBy('name');
    }

    public function isInStock(): bool
    {
        return $this->stock > 0;
    }

    public function isLowStock(): bool
    {
        return $this->stock > 0 && $this->stock <= self::LOW_STOCK_THRESHOLD;
    }

    /**
     * Price for display, e.g. "$14.90".
     */
    public function formattedPrice(): string
    {
        return '$'.number_format((float) $this->price, 2);
    }
}
