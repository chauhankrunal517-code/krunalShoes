<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        // Product information
        'product_name',
        'name',
        'slug',
        'sku',

        // Relationships
        'brand_id',
        'category_id',

        // Product details
        'brand',
        'gender',
        'color',
        'colors',
        'size_range',
        'sizes',
        'upper_material',
        'sole_material',
        'material',
        'sole_type',

        // Description
        'description',
        'short_description',

        // Pricing
        'purchase_price',
        'selling_price',
        'discount_percentage',

        // Inventory
        'stock',
        'stock_quantity',
        'weight',

        // Image
        'image',

        // Product status
        'is_active',
        'is_featured',
        'is_new_arrival',
        'is_best_seller',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'colors' => 'array',
            'sizes' => 'array',

            'purchase_price' => 'decimal:2',
            'selling_price' => 'decimal:2',
            'weight' => 'decimal:2',
            'discount_percentage' => 'decimal:2',

            'stock' => 'integer',
            'stock_quantity' => 'integer',

            'is_active' => 'boolean',
            'is_featured' => 'boolean',
            'is_new_arrival' => 'boolean',
            'is_best_seller' => 'boolean',
        ];
    }

    // Product belongs to a category
    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    // Product reviews
    public function reviews(): HasMany
    {
        return $this->hasMany(Review::class);
    }

    // Product order items
    public function orderItems(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }
}
