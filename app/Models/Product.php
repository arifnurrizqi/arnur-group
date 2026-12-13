<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $fillable = ['company_id', 'category_id', 'name', 'slug', 'landing_path', 'sku', 'summary', 'description', 'specifications', 'price', 'stock', 'images', 'is_featured', 'status', 'published_at'];

    protected function casts(): array
    {
        return ['specifications' => 'array', 'images' => 'array', 'price' => 'decimal:2', 'is_featured' => 'boolean', 'published_at' => 'datetime'];
    }

    public function company(): BelongsTo { return $this->belongsTo(Company::class); }
    public function category(): BelongsTo { return $this->belongsTo(Category::class); }
}
