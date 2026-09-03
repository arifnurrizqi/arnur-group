<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    protected $fillable = ['company_id', 'name', 'slug', 'type', 'description'];

    public function company(): BelongsTo { return $this->belongsTo(Company::class); }
    public function posts(): HasMany { return $this->hasMany(Post::class); }
    public function projects(): HasMany { return $this->hasMany(Project::class); }
    public function products(): HasMany { return $this->hasMany(Product::class); }
}
