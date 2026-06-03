<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Masyarakat extends Model
{
    protected $fillable = [
        'nomor_kk',
        'nomor_ktp',
        'nama',
        'alamat',
        'jenis_kelamin'
    ];

    public function keluhan(): HasMany
    {
        return $this->hasMany(Keluhan::class, 'masyarakat_id');
    }
}