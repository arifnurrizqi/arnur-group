<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Model;

class Project extends Model
{
    protected $fillable = ['company_id', 'category_id', 'title', 'slug', 'landing_path', 'client', 'summary', 'description', 'technologies', 'images', 'completion_date', 'is_featured', 'status', 'published_at'];

    protected function casts(): array
    {
        return ['technologies' => 'array', 'images' => 'array', 'completion_date' => 'date', 'is_featured' => 'boolean', 'published_at' => 'datetime'];
    }

    public function company(): BelongsTo { return $this->belongsTo(Company::class); }
    public function category(): BelongsTo { return $this->belongsTo(Category::class); }
}
