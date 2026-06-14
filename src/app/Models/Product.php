<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'price',
        'image',
        'description',
    ];

    public function seasons()
    {
        return $this->belongsToMany(Season::class, 'product_season');
    }

    public function getSeasonArrayAttribute()
    {
        return $value === null ? [] : explode(',', $value);
    }

    public function setSeasonArrayAttribute($value)
    {
        $this->attributes['season'] = is_array($value) ? implode(',', $value) : $value;
    }
}
