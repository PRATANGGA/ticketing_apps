<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Lokasi extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'lokasi';

    protected $fillable = [
        'nama_lokasi',
        'aktif',
    ];

    // =====================
    // Relationships
    // =====================

    public function events()
    {
        return $this->hasMany(Event::class);
    }

    // =====================
    // Scopes
    // =====================

    /**
     * Only return active locations.
     */
    public function scopeAktif($query)
    {
        return $query->where('aktif', 'Y');
    }
}
