<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;

class Guide extends Model
{
    /**
     * @var list<string>
     */
    protected $fillable = [
        'waste_id',
        'category_id',
        'title',
        'slug',
        'description',
        'materials',
        'steps',
        'safety_tips',
        'image',
        'is_featured',
    ];

    protected function casts(): array
    {
        return [
            'materials' => 'array',
            'steps' => 'array',
            'is_featured' => 'boolean',
        ];
    }

    /**
     * @return BelongsTo<Waste, $this>
     */
    public function waste(): BelongsTo
    {
        return $this->belongsTo(Waste::class);
    }

    /**
     * @return BelongsTo<Category, $this>
     */
    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function getImageUrlAttribute(): ?string
    {
        if (! $this->image) {
            return $this->waste?->image_url ?? $this->category?->image_url;
        }

        if (str_starts_with($this->image, 'http://') || str_starts_with($this->image, 'https://')) {
            return $this->image;
        }

        return Storage::disk('public')->url($this->image);
    }
}
