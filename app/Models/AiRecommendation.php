<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AiRecommendation extends Model
{
    protected $fillable = [
        'user_id',
        'occasion',
        'style',
        'weather_or_notes',
        'body_context_snapshot',
        'ai_model_used',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function outfits()
    {
        return $this->hasMany(Outfit::class);
    }
}
