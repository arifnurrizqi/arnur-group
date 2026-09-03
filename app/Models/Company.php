<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Model;
use Filament\Models\Contracts\HasName;

class Company extends Model implements HasName
{
    use HasFactory;

    protected $fillable = [
        'name', 'slug', 'domain', 'type', 'tagline', 'logo', 'primary_color',
        'accent_color', 'email', 'phone', 'instagram', 'seo_settings', 'is_active',
    ];

    protected function casts(): array
    {
        return ['seo_settings' => 'array', 'is_active' => 'boolean'];
    }

    public function users(): BelongsToMany
    {
        return $this->belongsToMany(User::class)->withPivot('role')->withTimestamps();
    }

    public function pages(): HasMany { return $this->hasMany(Page::class); }
    public function posts(): HasMany { return $this->hasMany(Post::class); }
    public function projects(): HasMany { return $this->hasMany(Project::class); }
    public function products(): HasMany { return $this->hasMany(Product::class); }
    public function inquiries(): HasMany { return $this->hasMany(Inquiry::class); }

    public function getFilamentName(): string
    {
        return $this->name;
    }
}
