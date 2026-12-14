<?php

namespace App\Http\Controllers;

use App\Models\Batch;
use App\Models\Product;

// publiskais API priekšgalsistēmai (tikai lasīšana)
class ApiController extends Controller
{
    // GET /api/products
    public function products()
    {
        return Product::all();
    }

    // GET /api/batches
    public function batches()
    {
        return Batch::with('product')->orderBy('produced_at', 'desc')->get();
    }
}
