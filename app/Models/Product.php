<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $fillable = ['name', 'type', 'alcohol', 'description', 'image'];

    // image_url tiks pievienots, kad produktu pārvērš JSON (API)
    protected $appends = ['image_url'];

    public function batches()
    {
        return $this->hasMany(Batch::class);
    }

    public function getImageUrlAttribute()
    {
        return $this->image
            ? asset('storage/' . $this->image)
            : asset('placeholder.png');
    }
}
