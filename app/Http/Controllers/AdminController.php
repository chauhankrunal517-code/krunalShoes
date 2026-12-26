<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Coupon;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class AdminController extends Controller
{
    public function dashboard(): View
    {
        $stats = [
            'revenue' => Order::where('payment_status', 'paid')->sum('grand_total'),
            'orders' => Order::count(),
            'customers' => User::where('role', 'customer')->count(),
            'products' => Product::count(),
            'low_stock' => Product::where('stock', '<=', 5)->count(),
        ];
        $recentOrders = Order::latest()->take(8)->get();

        return view('admin.dashboard', compact('stats', 'recentOrders'));
    }

    private function productQuery(Request $request): Builder
    {
        $query = Product::query()->with('category');

        if ($request->filled('q')) {
            $search = $request->string('q')->trim()->toString();
            $query->where(fn (Builder $builder) => $builder
                ->where('name', 'like', "%{$search}%")
                ->orWhere('sku', 'like', "%{$search}%"));
        }

        if ($request->filled('category_id')) {
            $query->where('category_id', $request->integer('category_id'));
        }

        if ($request->filled('brand')) {
            $query->where('brand', $request->string('brand')->toString());
        }

        if ($request->filled('status')) {
            match ($request->string('status')->toString()) {
                'active' => $query->where('is_active', true)->where('stock', '>', 0),
                'out_of_stock' => $query->where('stock', 0),
                'draft' => $query->where('status', 'draft'),
                'archived' => $query->where('status', 'archived'),
                default => null,
            };
        }

        if ($request->filled('min_price')) {
            $query->where('selling_price', '>=', $request->integer('min_price'));
        }

        if ($request->filled('max_price')) {
            $query->where('selling_price', '<=', $request->integer('max_price'));
        }

        match ($request->string('sort')->toString()) {
            'oldest' => $query->oldest(),
            'name' => $query->orderBy('name'),
            'price_low' => $query->orderBy('selling_price'),
            'price_high' => $query->orderByDesc('selling_price'),
            'stock_low' => $query->orderBy('stock'),
            default => $query->latest(),
        };

        return $query;
    }

    public function products(Request $request): View
    {
        $products = $this->productQuery($request)->paginate(10)->withQueryString();
        $categories = Category::query()
            ->where('is_active', true)
            ->orderByRaw("CASE gender WHEN 'men' THEN 0 WHEN 'women' THEN 1 WHEN 'kids' THEN 2 WHEN 'unisex' THEN 3 ELSE 4 END")
            ->orderBy('name')
            ->get();
        $brands = Product::query()->distinct()->orderBy('brand')->pluck('brand');
        $stats = [
            'total' => Product::count(),
            'active' => Product::where('is_active', true)->where('stock', '>', 0)->count(),
            'drafts' => Product::where('status', 'draft')->count(),
            'out_of_stock' => Product::where('stock', 0)->count(),
        ];

        return view('admin.products.index', compact('products', 'categories', 'brands', 'stats'));
    }

    public function exportProducts(Request $request): StreamedResponse
    {
        $products = $this->productQuery($request)->get();

        return response()->streamDownload(function () use ($products): void {
            $output = fopen('php://output', 'w');
            fputcsv($output, ['SKU', 'Product', 'Category', 'Brand', 'Price', 'Stock', 'Status']);

            foreach ($products as $product) {
                fputcsv($output, [
                    $product->sku,
                    $product->name,
                    $product->category->name,
                    $product->brand,
                    $product->selling_price,
                    $product->stock,
                    $product->is_active ? 'Active' : ucfirst($product->status),
                ]);
            }

            fclose($output);
        }, 'krunal-shoes-products.csv', ['Content-Type' => 'text/csv']);
    }

    public function bulkUpdateProducts(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'product_ids' => ['required', 'array', 'min:1'],
            'product_ids.*' => ['required', 'integer', 'exists:products,id'],
            'action' => ['required', 'in:active,draft,archived'],
        ]);
        $active = $validated['action'] === 'active';

        Product::query()->whereIn('id', $validated['product_ids'])->update([
            'status' => $validated['action'],
            'is_active' => $active,
        ]);

        return back()->with('success', 'Selected products updated.');
    }

    public function storeProduct(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'category_id' => ['required', 'exists:categories,id'],
            'name' => ['required', 'string', 'max:255'],
            'sku' => ['required', 'string', 'max:100', 'unique:products,sku'],
            'brand' => ['required', 'string', 'max:100'],
            'gender' => ['required', 'in:men,women,kids,unisex'],
            'color' => ['required', 'string', 'max:50'],
            'size' => ['required', 'string', 'max:50'],
            'material' => ['nullable', 'string', 'max:100'],
            'sole_type' => ['nullable', 'string', 'max:100'],
            'selling_price' => ['required', 'numeric', 'min:0'],
            'purchase_price' => ['nullable', 'numeric', 'min:0'],
            'discount_percentage' => ['nullable', 'integer', 'between:0,100'],
            'stock' => ['required', 'integer', 'min:0'],
            'description' => ['nullable', 'string'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:32768'],
            'is_featured' => ['nullable', 'boolean'],
            'is_new_arrival' => ['nullable', 'boolean'],
            'is_best_seller' => ['nullable', 'boolean'],
        ], [
            'image.max' => 'The image must be 32 MB or smaller.',
            'image.uploaded' => $this->imageUploadErrorMessage($request),
        ]);

        $categoryGender = Category::whereKey($validated['category_id'])->value('gender');
        if ($validated['gender'] !== 'unisex' && $categoryGender !== $validated['gender']) {
            throw ValidationException::withMessages([
                'category_id' => 'Choose a category that matches the selected gender.',
            ]);
        }

        $validated['slug'] = Str::slug($validated['name']).'-'.Str::lower(Str::random(5));
        $validated['is_active'] = true;
        $validated['colors'] = [$validated['color']];
        $validated['sizes'] = explode(',', $validated['size']);
        unset($validated['color'], $validated['size']);
        $validated['is_featured'] = $request->boolean('is_featured');
        $validated['is_new_arrival'] = $request->boolean('is_new_arrival');
        $validated['is_best_seller'] = $request->boolean('is_best_seller');

        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')->store('products', 'public');
        }

        Product::create($validated);

        return back()->with('success', 'Product added successfully!');
    }

    public function updateProduct(Request $request, Product $product): RedirectResponse
    {
        $validated = $request->validate([
            'category_id' => ['required', 'exists:categories,id'],
            'name' => ['required', 'string', 'max:255'],
            'sku' => ['required', 'string', 'max:100', 'unique:products,sku,'.$product->id],
            'brand' => ['required', 'string', 'max:100'],
            'gender' => ['required', 'in:men,women,kids,unisex'],
            'selling_price' => ['required', 'numeric', 'min:0'],
            'purchase_price' => ['nullable', 'numeric', 'min:0'],
            'discount_percentage' => ['nullable', 'integer', 'between:0,100'],
            'stock' => ['required', 'integer', 'min:0'],
            'is_active' => ['sometimes', 'boolean'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:32768'],
        ], [
            'image.max' => 'The image must be 32 MB or smaller.',
            'image.uploaded' => $this->imageUploadErrorMessage($request),
        ]);

        $categoryGender = Category::whereKey($validated['category_id'])->value('gender');
        if ($validated['gender'] !== 'unisex' && $categoryGender !== $validated['gender']) {
            throw ValidationException::withMessages([
                'category_id' => 'Choose a category that matches the selected gender.',
            ]);
        }

        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')->store('products', 'public');
        }

        $product->update($validated);

        return back()->with('success', 'Product updated successfully!');
    }

    public function destroyProduct(Product $product): RedirectResponse
    {
        $productId = $product->id;
        $imagePath = $product->image;

        $product->delete();

        if (
            $imagePath !== null
            && str_starts_with($imagePath, 'products/')
            && Storage::disk('public')->exists($imagePath)
            && ! Storage::disk('public')->delete($imagePath)
        ) {
            Log::warning('Unable to remove a deleted product image.', [
                'product_id' => $productId,
                'image_path' => $imagePath,
            ]);
        }

        return back()->with('success', 'Product deleted successfully!');
    }

    private function imageUploadErrorMessage(Request $request): string
    {
        $image = $request->file('image');

        if (! $image instanceof UploadedFile || $image->isValid()) {
            return 'PHP could not receive the image. Retry with a JPG, PNG, or WebP file up to 32 MB.';
        }

        $uploadError = $image->getError();
        Log::warning('Product image upload failed before Laravel could process it.', [
            'upload_error_code' => $uploadError,
        ]);

        return match ($uploadError) {
            UPLOAD_ERR_INI_SIZE, UPLOAD_ERR_FORM_SIZE => 'PHP rejected the image because it exceeded the server upload limit. The application allows files up to 32 MB.',
            UPLOAD_ERR_PARTIAL => 'The image upload was interrupted. Please try uploading it again.',
            UPLOAD_ERR_NO_TMP_DIR => 'PHP could not find its upload temporary directory. Check the PHP upload_tmp_dir setting.',
            UPLOAD_ERR_CANT_WRITE => 'PHP could not write the uploaded image to temporary storage. Check the temporary directory permissions and available disk space.',
            UPLOAD_ERR_EXTENSION => 'A PHP extension stopped the image upload. Check the PHP error log.',
            default => 'PHP rejected the image upload (error code '.$uploadError.'). Check the PHP error log.',
        };
    }

    public function orders(): View
    {
        $orders = Order::with('items')->latest()->paginate(15);

        return view('admin.orders.index', compact('orders'));
    }

    public function updateOrder(Request $request, Order $order): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', 'in:placed,confirmed,shipped,delivered,cancelled,returned'],
            'payment_status' => ['required', 'in:pending,paid,failed,refunded'],
        ]);
        $order->update($validated);

        return back()->with('success', 'Order updated.');
    }

    public function customers(): View
    {
        $customers = User::query()
            ->where('role', 'customer')
            ->withCount('orders')
            ->latest()
            ->paginate(15);

        return view('admin.customers.index', compact('customers'));
    }

    public function inventory(): View
    {
        $products = Product::with('category')->orderBy('stock')->paginate(15);
        $lowStockCount = Product::where('stock', '<=', 5)->count();

        return view('admin.inventory.index', compact('products', 'lowStockCount'));
    }

    public function updateStock(Request $request, Product $product): RedirectResponse
    {
        $validated = $request->validate([
            'stock' => ['required', 'integer', 'min:0'],
        ]);

        $product->update($validated);

        return back()->with('success', 'Stock quantity updated.');
    }

    public function reports(): View
    {
        $monthlyOrders = Order::query()
            ->selectRaw('YEAR(created_at) as year, MONTH(created_at) as month, COUNT(*) as order_count, SUM(grand_total) as revenue')
            ->where('created_at', '>=', now()->subMonths(5)->startOfMonth())
            ->groupByRaw('YEAR(created_at), MONTH(created_at)')
            ->orderByRaw('YEAR(created_at), MONTH(created_at)')
            ->get();
        $topProducts = Product::query()
            ->withSum('orderItems as units_sold', 'quantity')
            ->orderByDesc('units_sold')
            ->take(5)
            ->get();

        return view('admin.reports.index', compact('monthlyOrders', 'topProducts'));
    }

    public function settings(): View
    {
        $settings = [
            'store_name' => config('app.name'),
            'store_url' => config('app.url'),
            'contact_email' => config('mail.from.address'),
            'contact_phone' => null,
            'currency_code' => config('store.currency.code'),
            'currency_symbol' => config('store.currency.symbol'),
            'tax_name' => config('store.tax.name'),
            'tax_rate' => (float) config('store.tax.rate'),
            'shipping_fee' => (float) config('store.shipping.fee'),
            'free_shipping_threshold' => (float) config('store.shipping.free_threshold'),
        ];

        return view('admin.settings.index', compact('settings'));
    }

    public function coupons(): View
    {
        $coupons = Coupon::latest()->paginate(15);

        return view('admin.coupons.index', compact('coupons'));
    }

    public function storeCoupon(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'code' => ['required', 'string', 'max:30', 'unique:coupons,code'],
            'type' => ['required', 'in:percentage,fixed'],
            'value' => ['required', 'numeric', 'min:0'],
            'minimum_order_amount' => ['nullable', 'numeric', 'min:0'],
            'maximum_discount' => ['nullable', 'numeric', 'min:0'],
            'usage_limit' => ['nullable', 'integer', 'min:1'],
            'expires_at' => ['nullable', 'date'],
        ]);
        $validated['code'] = strtoupper($validated['code']);
        Coupon::create($validated);

        return back()->with('success', 'Coupon created.');
    }
}
