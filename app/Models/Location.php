<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Location extends Model
{
    public const FACILITY_TYPES = [
        'bank_sampah' => 'Bank Sampah',
        'daur_ulang' => 'Pengumpulan Daur Ulang',
        'sampah_khusus' => 'Penampungan Sampah Khusus (B3)',
        'pengolahan' => 'Fasilitas Pengolahan / Kompos',
    ];

    /**
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'slug',
        'facility_type',
        'address',
        'city',
        'province',
        'latitude',
        'longitude',
        'phone',
        'operating_hours',
        'description',
        'verification_status',
        'verified_at',
    ];

    protected function casts(): array
    {
        return [
            'latitude' => 'float',
            'longitude' => 'float',
            'verified_at' => 'date',
        ];
    }

    /**
     * @return BelongsToMany<Waste, $this>
     */
    public function wastes(): BelongsToMany
    {
        return $this->belongsToMany(Waste::class, 'location_waste')
            ->withPivot('notes')
            ->withTimestamps();
    }

    public function getFacilityTypeLabelAttribute(): string
    {
        return self::FACILITY_TYPES[$this->facility_type] ?? ucfirst(str_replace('_', ' ', $this->facility_type));
    }

    public function isVerified(): bool
    {
        return $this->verification_status === 'verified';
    }

    public function isDemo(): bool
    {
        return $this->verification_status === 'demo';
    }

    public function hasCoordinates(): bool
    {
        return $this->latitude !== null && $this->longitude !== null;
    }

    public function mapsUrl(): string
    {
        if ($this->hasCoordinates()) {
            return "https://www.google.com/maps/dir/?api=1&destination={$this->latitude},{$this->longitude}";
        }

        return 'https://www.google.com/maps/search/?api=1&query='.urlencode($this->name.' '.$this->address.' '.$this->city);
    }

    public function openStreetMapUrl(): string
    {
        if ($this->hasCoordinates()) {
            return "https://www.openstreetmap.org/?mlat={$this->latitude}&mlon={$this->longitude}#map=16/{$this->latitude}/{$this->longitude}";
        }

        return 'https://www.openstreetmap.org/search?query='.urlencode($this->address.' '.$this->city);
    }

    public function scopeSearch(Builder $query, string $term): Builder
    {
        $escaped = addcslashes(trim($term), '%_\\');

        return $query->where(function (Builder $w) use ($escaped): void {
            $w->where('name', 'like', "%{$escaped}%")
                ->orWhere('address', 'like', "%{$escaped}%")
                ->orWhere('city', 'like', "%{$escaped}%")
                ->orWhere('province', 'like', "%{$escaped}%");
        });
    }
}
