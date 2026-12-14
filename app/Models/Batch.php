<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Batch extends Model
{
    // visi iespējamie partijas statusi
    const STATUSES = ['vārīšana', 'raudzēšana', 'nogatavināšana', 'pildīšana', 'gatavs'];

    protected $fillable = ['product_id', 'number', 'produced_at', 'liters', 'status', 'notes'];

    public function product()
    {
        return $this->belongsTo(Product::class);
    }
}
