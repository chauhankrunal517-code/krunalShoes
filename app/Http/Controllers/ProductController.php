<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;

class ProductController extends Controller
{
    /**
     * Display all products.
     */
    public function index()
    {
        $products = Product::latest()->paginate(10);

        return view('admin.products.index', compact('products'));
    }

    /**
     * Show the create product form.
     */
    public function create()
    {
        return view('admin.products.create');
    }

    /**
     * Store a new product.
     */
    public function store(Request $request)
    {
        // Validate product information
        $validated = $request->validate([
            'product_name' => 'required|string|max:255',
            'sku' => 'required|string|max:100|unique:products,sku',

            'brand_id' => 'nullable|integer',
            'category_id' => 'nullable|integer',

            'gender' => 'nullable|string|max:50',
            'color' => 'nullable|string|max:50',
            'size_range' => 'nullable|string|max:100',

            'upper_material' => 'nullable|string|max:100',
            'sole_material' => 'nullable|string|max:100',

            'selling_price' => 'required|numeric|min:0',
            'purchase_price' => 'required|numeric|min:0',

            'stock_quantity' => 'required|integer|min:0',

            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:16384',

            'description' => 'nullable|string',

            'is_featured' => 'nullable|boolean',
            'is_new_arrival' => 'nullable|boolean',
            'is_best_seller' => 'nullable|boolean',
        ]);

        // Handle product image upload
        if ($request->hasFile('image')) {

            $file = $request->file('image');

            // Check image validity
            if (!$file->isValid()) {
                return back()
                    ->withInput()
                    ->withErrors([
                        'image' => $file->getErrorMessage()
                    ]);
            }

            try {

                // Store image in public/products directory
                $imagePath = $file->store('products', 'public');

                if (!$imagePath) {
                    throw new \Exception(
                        'Laravel could not store the image.'
                    );
                }

                $validated['image'] = $imagePath;

            } catch (\Throwable $e) {

                Log::error('KRUNAL SHOES image upload error', [
                    'message' => $e->getMessage(),
                ]);

                return back()
                    ->withInput()
                    ->withErrors([
                        'image' => 'Image upload failed. Please try again.'
                    ]);
            }
        }

        // Handle checkbox values
        $validated['is_featured'] =
            $request->boolean('is_featured');

        $validated['is_new_arrival'] =
            $request->boolean('is_new_arrival');

        $validated['is_best_seller'] =
            $request->boolean('is_best_seller');

        // Create product
        Product::create($validated);

        // Redirect after successful creation
        return redirect()
            ->route('admin.products.index')
            ->with('success', 'Product added successfully!');
    }

    /**
     * Show product details.
     */
    public function show(Product $product)
    {
        return view('admin.products.show', compact('product'));
    }

    /**
     * Show edit product form.
     */
    public function edit(Product $product)
    {
        return view('admin.products.edit', compact('product'));
    }

    /**
     * Update product information.
     */
    public function update(Request $request, Product $product)
    {
        $validated = $request->validate([
            'product_name' => 'required|string|max:255',

            'sku' => 'required|string|max:100|unique:products,sku,' . $product->id,

            'brand_id' => 'nullable|integer',
            'category_id' => 'nullable|integer',

            'gender' => 'nullable|string|max:50',
            'color' => 'nullable|string|max:50',
            'size_range' => 'nullable|string|max:100',

            'upper_material' => 'nullable|string|max:100',
            'sole_material' => 'nullable|string|max:100',

            'selling_price' => 'required|numeric|min:0',
            'purchase_price' => 'required|numeric|min:0',

            'stock_quantity' => 'required|integer|min:0',

            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:16384',

            'description' => 'nullable|string',

            'is_featured' => 'nullable|boolean',
            'is_new_arrival' => 'nullable|boolean',
            'is_best_seller' => 'nullable|boolean',
        ]);

        // Upload new image if provided
        if ($request->hasFile('image')) {

            $file = $request->file('image');

            if (!$file->isValid()) {
                return back()
                    ->withInput()
                    ->withErrors([
                        'image' => $file->getErrorMessage()
                    ]);
            }

            try {

                $imagePath = $file->store('products', 'public');

                if (!$imagePath) {
                    throw new \Exception(
                        'Laravel could not store the image.'
                    );
                }

                // Delete old image
                if ($product->image) {
                    Storage::disk('public')->delete($product->image);
                }

                $validated['image'] = $imagePath;

            } catch (\Throwable $e) {

                Log::error('KRUNAL SHOES image update error', [
                    'message' => $e->getMessage(),
                ]);

                return back()
                    ->withInput()
                    ->withErrors([
                        'image' => 'Image upload failed. Please try again.'
                    ]);
            }
        }

        $validated['is_featured'] =
            $request->boolean('is_featured');

        $validated['is_new_arrival'] =
            $request->boolean('is_new_arrival');

        $validated['is_best_seller'] =
            $request->boolean('is_best_seller');

        $product->update($validated);

        return redirect()
            ->route('admin.products.index')
            ->with('success', 'Product updated successfully!');
    }

    /**
     * Delete product.
     */
    public function destroy(Product $product)
    {
        // Delete product image
        if ($product->image) {
            Storage::disk('public')->delete($product->image);
        }

        $product->delete();

        return redirect()
            ->route('admin.products.index')
            ->with('success', 'Product deleted successfully!');
    }
}
