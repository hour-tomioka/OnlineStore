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

        return view('products.index', [
            'products' => $products,
            'categories' => Category::withCount('products')->orderBy('name')->get(),
            'activeCategory' => $category,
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
