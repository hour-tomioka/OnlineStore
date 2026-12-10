<?php

declare(strict_types=1);

namespace App\Services;

use App\Enums\OrderStatus;
use App\Models\Order;
use App\Models\Product;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;

/**
 * Numbers for the admin dashboard charts. Cancelled orders never count.
 *
 * The grouping by day is done in PHP (not with SQL date functions), so it works
 * the same on MySQL and on the SQLite database used by the tests.
 */
class SalesReportService
{
    public const int DAYS = 30;

    public const int TOP_PRODUCTS = 5;

    /**
     * @return array{labels: list<string>, revenue: list<float>, orders: list<int>, top_products: list<array{name: string, units: int}>}
     */
    public function lastThirtyDays(): array
    {
        $from = now()->subDays(self::DAYS - 1)->startOfDay(); // 29 days ago + today = 30 days

        $ordersByDay = Order::query()
            ->where('status', '!=', OrderStatus::Cancelled)
            ->where('created_at', '>=', $from)
            ->get(['total', 'created_at'])
            ->groupBy(fn (Order $order): string => $order->created_at->toDateString());

        $labels = [];
        $revenue = [];
        $orders = [];

        // One entry for EVERY day, so days without orders show as 0 instead of being skipped
        for ($day = $from->copy(); $day->lte(now()); $day->addDay()) {
            /** @var Collection<int, Order> $ordersThatDay */
            $ordersThatDay = $ordersByDay->get($day->toDateString(), collect());

            $labels[] = $day->format('M j');
            $revenue[] = round((float) $ordersThatDay->sum('total'), 2);
            $orders[] = $ordersThatDay->count();
        }

        return [
            'labels' => $labels,
            'revenue' => $revenue,
            'orders' => $orders,
            'top_products' => $this->topProducts($from),
        ];
    }

    /**
     * The best sellers by units in non-cancelled orders since $from.
     *
     * @return list<array{name: string, units: int}>
     */
    private function topProducts(Carbon $from): array
    {
        $countedItems = fn (Builder $items): Builder => $items->whereHas('order', fn (Builder $order): Builder => $order
            ->where('status', '!=', OrderStatus::Cancelled)
            ->where('created_at', '>=', $from));

        return Product::query()
            ->whereHas('orderItems', $countedItems)
            ->withSum(['orderItems as units' => $countedItems], 'quantity')
            ->orderByDesc('units')
            ->orderBy('name')
            ->limit(self::TOP_PRODUCTS)
            ->get()
            ->map(fn (Product $product): array => [
                'name' => $product->name,
                'units' => (int) $product->units,
            ])
            ->values()
            ->all();
    }
}
