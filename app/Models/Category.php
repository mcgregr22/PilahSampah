<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Storage;

class Category extends Model
{
    /**
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'slug',
        'description',
        'characteristics',
        'image',
        'icon',
        'color',
        'ink',
        'bin_type',
        'bin_label',
        'sort_order',
    ];

    /**
     * @return HasMany<Waste, $this>
     */
    public function wastes(): HasMany
    {
        return $this->hasMany(Waste::class)->orderBy('name');
    }

    /**
     * @return HasMany<Guide, $this>
     */
    public function guides(): HasMany
    {
        return $this->hasMany(Guide::class)->orderBy('title');
    }

    public function getImageUrlAttribute(): ?string
    {
        if (! $this->image) {
            return null;
        }

        if (str_starts_with($this->image, 'http://') || str_starts_with($this->image, 'https://')) {
            return $this->image;
        }

        return Storage::disk('public')->url($this->image);
    }

    /**
     * @return array<string, mixed>
     */
    public function getBinMetaAttribute(): array
    {
        $bins = config('pilah.bins', []);

        return $bins[$this->bin_type] ?? $bins['residu'] ?? [
            'label' => $this->bin_label ?: 'Bak Sampah',
            'short_label' => $this->name,
            'color_name' => '-',
            'color' => $this->color ?: '#374151',
            'ink' => $this->ink ?: '#ffffff',
            'description' => $this->description,
            'source_note' => '',
        ];
    }
}
