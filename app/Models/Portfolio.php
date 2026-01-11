<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;
use App\Models\PortfolioImage;

class Portfolio extends Model
{
    protected $fillable = [
        'title',
        'slug',
        'category',
        'description',
        'image',
        'is_published',
    ];

    protected static function booted()
    {
        static::creating(function ($portfolio) {
            $portfolio->slug = Str::slug($portfolio->title);
        });
    }

    public function images()
    {
        return $this->hasMany(PortfolioImage::class);
    }
}
