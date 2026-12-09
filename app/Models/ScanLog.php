<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ScanLog extends Model
{
    protected $guarded = [];

    protected function casts(): array
    {
        return [
            'was_correct' => 'boolean',
            'detections' => 'array',
        ];
    }

    /**
     * @return BelongsTo<Waste, $this>
     */
    public function predictedWaste(): BelongsTo
    {
        return $this->belongsTo(Waste::class, 'predicted_item_id');
    }

    /**
     * @return BelongsTo<Waste, $this>
     */
    public function finalWaste(): BelongsTo
    {
        return $this->belongsTo(Waste::class, 'final_item_id');
    }
}
