<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Keluhan extends Model
{
    protected $table = 'keluhan';

    protected $fillable = [
        'keluhan',
        'status',
        'rejected_reason',
        'masyarakat_id'
    ];

    public function masyarakat(): BelongsTo
    {
        return $this->belongsTo(Masyarakat::class, 'masyarakat_id');
    }
}