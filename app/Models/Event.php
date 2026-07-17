<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class Event extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'kategori_id',
        'lokasi_id',
        'judul',
        'deskripsi',
        'gambar',
        'tanggal_waktu',
    ];

    protected $casts = [
        'tanggal_waktu' => 'datetime',
    ];

    // =====================
    // Relationships
    // =====================

    public function tikets()
    {
        return $this->hasMany(Tiket::class);
    }

    public function kategori()
    {
        return $this->belongsTo(Kategori::class);
    }

    public function lokasi()
    {
        return $this->belongsTo(Lokasi::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function orders()
    {
        return $this->hasMany(Order::class);
    }

    // =====================
    // Accessors
    // =====================

    /**
     * Get the status of the event.
     * - "Upcoming" if tanggal_waktu > now()
     * - "Ongoing" if the event started within the last 3 hours
     * - "Completed" if the event ended (more than 3 hours ago)
     */
    public function getStatusAttribute(): string
    {
        $now = Carbon::now();
        $eventTime = $this->tanggal_waktu;

        if ($eventTime > $now) {
            return 'Upcoming';
        }

        // Event is ongoing if it started within the last 3 hours
        if ($eventTime->diffInHours($now, false) <= 3) {
            return 'Ongoing';
        }

        return 'Completed';
    }

    /**
     * Get the image URL for the event.
     * - Returns the URL directly if it's a valid URL
     * - Returns the storage URL if the file exists in storage
     * - Returns default 'konser.jpg' as fallback
     */
    public function getImageUrlAttribute(): string
    {
        $gambar = $this->gambar;

        // Check if it's a valid URL
        if ($gambar && filter_var($gambar, FILTER_VALIDATE_URL)) {
            return $gambar;
        }

        // Check if file exists in storage
        if ($gambar && Storage::disk('public')->exists($gambar)) {
            return asset('storage/' . $gambar);
        }

        // Default fallback
        return asset('storage/konser.jpg');
    }

    /**
     * Get the display name of the location (null-safe).
     * Returns nama + kota if available, or '-' as fallback.
     */
    public function getLokasiNamaAttribute(): string
    {
        if ($this->lokasi) {
            return $this->lokasi->nama_lengkap;
        }
        return '-';
    }

    // =====================
    // Helper Methods
    // =====================

    /**
     * Check if the event has any sales/orders.
     */
    public function hasSales(): bool
    {
        return $this->orders()->exists();
    }

    // =====================
    // Query Scopes
    // =====================

    /**
     * Scope to filter upcoming events.
     */
    public function scopeUpcoming($query)
    {
        return $query->where('tanggal_waktu', '>', Carbon::now());
    }

    /**
     * Scope to filter ongoing events (within 3 hours of start time).
     */
    public function scopeOngoing($query)
    {
        $now = Carbon::now();
        return $query->where('tanggal_waktu', '<=', $now)
                     ->where('tanggal_waktu', '>=', $now->copy()->subHours(3));
    }

    /**
     * Scope to filter completed events (more than 3 hours past start time).
     */
    public function scopeCompleted($query)
    {
        return $query->where('tanggal_waktu', '<', Carbon::now()->subHours(3));
    }
}
