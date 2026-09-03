<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphTo;
use Illuminate\Database\Eloquent\Model;

class Inquiry extends Model
{
    protected $fillable = ['company_id', 'inquirable_type', 'inquirable_id', 'source', 'name', 'email', 'phone', 'message', 'status', 'notes'];

    public function company(): BelongsTo { return $this->belongsTo(Company::class); }
    public function inquirable(): MorphTo { return $this->morphTo(); }
}
