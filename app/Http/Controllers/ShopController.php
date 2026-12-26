<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ShopController extends Controller
{
    public function home(): View
    {
        $featured = Product::query()->where('is_active', true)->where('is_featured', true)->latest()->take(8)->get();
        $newArrivals = Product::query()->where('is_active', true)->where('is_new_arrival', true)->latest()->take(8)->get();
        $categories = Category::query()
            ->where('is_active', true)
            ->whereIn('gender', ['men', 'women', 'kids'])
            ->orderBy('gender')
            ->get()
            ->unique('gender')
            ->values();

        return view('home', compact('featured', 'newArrivals', 'categories'));
    }

    public function index(Request $request): View
    {
        $query = Product::query()->with('category')->where('is_active', true);

        if ($request->filled('q')) {
            $search = $request->string('q')->trim()->toString();
            $query->where(function ($builder) use ($search) {
                $builder->where('name', 'like', "%{$search}%")
                    ->orWhere('sku', 'like', "%{$search}%")
                    ->orWhere('brand', 'like', "%{$search}%");
            });
        }

        if ($request->filled('gender')) {
            $query->where('gender', $request->string('gender')->toString());
        }

        if ($request->filled('category')) {
            $category = $request->string('category')->toString();
            $query->whereHas('category', fn ($builder) => $builder->where('slug', $category));
        }

        if ($request->filled('brand')) {
            $query->where('brand', $request->string('brand')->toString());
        }

        if ($request->filled('size')) {
            $size = $request->string('size')->toString();
            $query->whereJsonContains('sizes', $size);
        }

        if ($request->filled('min_price')) {
            $query->where('selling_price', '>=', $request->integer('min_price'));
        }

        if ($request->filled('max_price')) {
            $query->where('selling_price', '<=', $request->integer('max_price'));
        }

        if ($request->boolean('in_stock')) {
            $query->where('stock', '>', 0);
        }

        match ($request->string('sort')->toString()) {
            'price_low' => $query->orderBy('selling_price'),
            'price_high' => $query->orderByDesc('selling_price'),
            'name_asc' => $query->orderBy('name'),
            'newest', '' => $query->latest(),
            default => $query->latest(),
        };

        $products = $query->paginate(12)->withQueryString();
        $categories = Category::where('is_active', true)->orderBy('gender')->orderBy('name')->get();
        $brands = Product::query()->where('is_active', true)->distinct()->orderBy('brand')->pluck('brand');

        return view('shop.index', compact('products', 'categories', 'brands'));
    }

    public function show(Product $product): View
    {
        abort_if(! $product->is_active, 404);

        $related = Product::query()
            ->where('is_active', true)
            ->where('category_id', $product->category_id)
            ->where('id', '!=', $product->id)
            ->take(4)
            ->get();

        $reviews = $product->reviews()->where('is_approved', true)->with('user')->latest()->get();

        return view('shop.show', compact('product', 'related', 'reviews'));
    }
}
