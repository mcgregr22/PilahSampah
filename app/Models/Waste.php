<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Storage;

class Waste extends Model
{
    /**
     * @var list<string>
     */
    protected $fillable = [
        'category_id',
        'name',
        'slug',
        'description',
        'characteristics',
        'recyclable',
        'preparation_guide',
        'processing_guide',
        'image',
        'material_type',
        'bin_type',
        'bin_color',
        'bin_label',
        'disposal_note',
        'needs_washing',
        'note',
        'source',
        'yolo_class',
        'keywords',
    ];

    protected function casts(): array
    {
        return [
            'recyclable' => 'boolean',
            'needs_washing' => 'boolean',
        ];
    }

    /**
     * @return BelongsTo<Category, $this>
     */
    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    /**
     * @return HasMany<Guide, $this>
     */
    public function guides(): HasMany
    {
        return $this->hasMany(Guide::class);
    }

    /**
     * @return BelongsToMany<Location, $this>
     */
    public function locations(): BelongsToMany
    {
        return $this->belongsToMany(Location::class, 'location_waste')
            ->withPivot('notes')
            ->withTimestamps();
    }

    public function getImageUrlAttribute(): ?string
    {
        if (! $this->image) {
            return $this->category?->image_url;
        }

        if (str_starts_with($this->image, 'http://') || str_starts_with($this->image, 'https://')) {
            return $this->image;
        }

        return Storage::disk('public')->url($this->image);
    }

    /**
     * @return array{type: string, label: string, short_label: string, color_name: string, color: string, ink: string, note: string, source_note: string}
     */
    public function getBinMetaAttribute(): array
    {
        $bins = config('pilah.bins', []);
        $binType = $this->bin_type ?: ($this->category?->bin_type ?? 'residu');
        $configured = $bins[$binType] ?? $bins['residu'] ?? [
            'label' => 'Bak Residu',
            'short_label' => 'Residu',
            'color_name' => 'Abu-abu',
            'color' => '#374151',
            'ink' => '#ffffff',
            'description' => '',
            'source_note' => '',
        ];

        $color = $this->bin_color ?: ($configured['color'] ?? '#374151');
        $ink = $this->bin_color ? $this->contrastInk($color) : ($configured['ink'] ?? '#ffffff');

        return [
            'type' => $binType,
            'label' => $this->bin_label ?: ($configured['label'] ?? 'Bak Residu'),
            'short_label' => $configured['short_label'] ?? ucfirst($binType),
            'color_name' => $configured['color_name'] ?? '-',
            'color' => $color,
            'ink' => $ink,
            'note' => $this->disposal_note ?: ($configured['description'] ?? ''),
            'source_note' => $configured['source_note'] ?? '',
        ];
    }

    public function scopeSearch(Builder $query, string $term): Builder
    {
        $escaped = addcslashes(trim($term), '%_\\');

        return $query->where(function (Builder $w) use ($escaped): void {
            $w->where('name', 'like', "%{$escaped}%")
                ->orWhere('description', 'like', "%{$escaped}%")
                ->orWhere('characteristics', 'like', "%{$escaped}%")
                ->orWhere('keywords', 'like', "%{$escaped}%")
                ->orWhere('bin_label', 'like', "%{$escaped}%")
                ->orWhere('yolo_class', 'like', "%{$escaped}%");
        });
    }

    private function contrastInk(string $hex): string
    {
        $clean = ltrim($hex, '#');
        if (strlen($clean) !== 6 || ! ctype_xdigit($clean)) {
            return '#ffffff';
        }

        $r = hexdec(substr($clean, 0, 2));
        $g = hexdec(substr($clean, 2, 2));
        $b = hexdec(substr($clean, 4, 2));
        $luminance = (0.299 * $r) + (0.587 * $g) + (0.114 * $b);

        return $luminance > 155 ? '#1f1a00' : '#ffffff';
    }
}
