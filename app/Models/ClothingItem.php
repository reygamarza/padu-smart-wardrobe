<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ClothingItem extends Model
{
    protected $fillable = [
        'user_id',
        'category_id',
        'name',
        'color',
        'fit_type',
        'size_label',
        'image_path',
        'notes',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function category()
    {
        return $this->belongsTo(ClothingCategory::class, 'category_id');
    }

    public function outfits()
    {
        return $this->belongsToMany(Outfit::class, 'outfit_items')
                    ->withPivot('role_in_outfit')
                    ->withTimestamps();
    }
}
