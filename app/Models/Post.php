<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Model;

class Post extends Model
{
    protected $fillable = ['company_id', 'category_id', 'author_id', 'title', 'slug', 'excerpt', 'content', 'featured_image', 'seo_title', 'seo_description', 'status', 'published_at'];

    protected function casts(): array { return ['published_at' => 'datetime']; }

    public function company(): BelongsTo { return $this->belongsTo(Company::class); }
    public function category(): BelongsTo { return $this->belongsTo(Category::class); }
    public function author(): BelongsTo { return $this->belongsTo(User::class, 'author_id'); }
}
