<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Outfit extends Model
{
    protected $fillable = [
        'ai_recommendation_id',
        'title',
        'styling_reason',
        'color_harmony_notes',
        'proportion_notes',
        'is_favorite',
    ];

    protected function casts(): array
    {
        return [
            'is_favorite' => 'boolean',
        ];
    }

    public function recommendation()
    {
        return $this->belongsTo(AiRecommendation::class, 'ai_recommendation_id');
    }

    public function items()
    {
        return $this->belongsToMany(ClothingItem::class, 'outfit_items')
                    ->withPivot('role_in_outfit')
                    ->withTimestamps();
    }
}
