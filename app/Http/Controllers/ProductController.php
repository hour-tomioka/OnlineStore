<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ProductController extends Controller
{
    /**
     * How many best sellers the shop home carousel shows.
     */
    public const int BEST_SELLERS = 5;

    /**
     * Public shop home: product grid with category, search and sort filters.
     */
    public function index(Request $request): View
    {
        $category = $request->string('category')->trim()->toString();
        $search = $request->string('q')->trim()->toString();
        $sort = $request->string('sort')->toString();

        if (! array_key_exists($sort, Product::SORT_OPTIONS)) {
            $sort = 'newest';
        }

        $products = Product::query()
            ->with(['category', 'primaryImage'])
            ->inCategory($category)
            ->search($search)
            ->sortBy($sort)
            ->paginate(12)
            ->withQueryString();

        // The best-seller carousel is only on the plain shop home, not on search or category results
        $isShopHome = $category === '' && $search === '' && $products->currentPage() === 1;

        return view('products.index', [
            'products' => $products,
            'bestSellers' => $isShopHome
                ? Product::query()
                    ->with(['category', 'primaryImage'])
                    ->bestSelling()
                    ->where('stock', '>', 0) // only products that can be added to the cart
                    ->limit(self::BEST_SELLERS)
                    ->get()
                : collect(),
            'activeCategory' => $category,
            'activeCategoryName' => $category === '' ? null : Category::where('slug', $category)->value('name'),
            'search' => $search,
            'sort' => $sort,
            'sortOptions' => Product::SORT_OPTIONS,
        ]);
    }

    /**
     * Product detail page. Route model binding looks the product up by slug
     * and returns 404 for an unknown slug.
     */
    public function show(Product $product): View
    {
        $product->load([
            'category',
            'images' => fn ($query) => $query->orderByDesc('is_primary')->orderBy('id'),
        ]);

        return view('products.show', ['product' => $product]);
    }
}
