<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Lokasi extends Model
{
    use HasFactory;

    protected $fillable = [
        'nama',
        'alamat',
        'kota',
    ];

    // =====================
    // Relationships
    // =====================

    public function events()
    {
        return $this->hasMany(Event::class);
    }

    // =====================
    // Accessors
    // =====================

    /**
     * Get the full display name of the location.
     */
    public function getNamaLengkapAttribute(): string
    {
        $parts = array_filter([$this->nama, $this->kota]);
        return implode(', ', $parts);
    }
}
