<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BodyProfile extends Model
{
    protected $fillable = [
        'user_id',
        'height_cm',
        'weight_kg',
        'usual_size',
        'fit_preference',
        'silhouette_notes',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
