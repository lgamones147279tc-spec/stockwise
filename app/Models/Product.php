<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'product_code',
        'product_name',
        'product_type',
        'category_id',
        'supplier_id',
        'description',
        'purchase_price',
        'selling_price',
        'stock_quantity',
        'minimum_stock',
    ];

    protected function casts(): array
    {
        return [
            'purchase_price' => 'decimal:2',
            'selling_price' => 'decimal:2',
            'stock_quantity' => 'integer',
            'minimum_stock' => 'integer',
        ];
    }

    // Product belongs to a category
    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    // Product belongs to a supplier
    public function supplier()
    {
        return $this->belongsTo(Supplier::class);
    }

    // Product has many stock transactions
    public function stockTransactions()
    {
        return $this->hasMany(StockTransaction::class);
    }

    // Product has many sale items
    public function saleItems()
    {
        return $this->hasMany(SaleItem::class);
    }
}