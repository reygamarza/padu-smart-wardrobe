<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ClothingCategory extends Model
{
    protected $fillable = [
        'name',
        'slug',
        'description',
    ];

    public function clothingItems()
    {
        return $this->hasMany(ClothingItem::class, 'category_id');
    }
}
