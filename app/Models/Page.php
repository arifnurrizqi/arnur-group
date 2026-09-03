<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Model;

class Page extends Model
{
    protected $fillable = ['company_id', 'title', 'slug', 'template', 'content', 'seo_title', 'seo_description', 'status', 'published_at'];

    protected function casts(): array { return ['published_at' => 'datetime']; }

    public function company(): BelongsTo { return $this->belongsTo(Company::class); }
}
