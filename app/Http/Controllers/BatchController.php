<?php

namespace App\Http\Controllers;

use App\Models\Batch;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class BatchController extends Controller
{
    public function index()
    {
        // with('product') ielādē produktus uzreiz, lai nebūtu liekas SQL vaicājumi
        $batches = Batch::with('product')->orderBy('produced_at', 'desc')->get();
        return view('batches.index', compact('batches'));
    }

    public function create()
    {
        return view('batches.form', [
            'batch' => new Batch(),
            'products' => Product::all(),
        ]);
    }

    public function store(Request $request)
    {
        Batch::create($this->validateBatch($request));

        return redirect('/admin/batches')->with('message', 'Partija pievienota.');
    }

    public function edit(Batch $batch)
    {
        return view('batches.form', [
            'batch' => $batch,
            'products' => Product::all(),
        ]);
    }

    public function update(Request $request, Batch $batch)
    {
        $batch->update($this->validateBatch($request, $batch));

        return redirect('/admin/batches')->with('message', 'Partija saglabāta.');
    }

    public function destroy(Batch $batch)
    {
        $batch->delete();

        return redirect('/admin/batches')->with('message', 'Partija izdzēsta.');
    }

    private function validateBatch(Request $request, $batch = null)
    {
        return $request->validate([
            'product_id' => 'required|exists:products,id',
            // numuram jābūt unikālam (labojot ignorē pašu partiju)
            'number' => ['required', 'max:50', Rule::unique('batches')->ignore($batch)],
            'produced_at' => 'required|date',
            'liters' => 'required|integer|min:1',
            'status' => ['required', Rule::in(Batch::STATUSES)],
            'notes' => 'nullable',
        ]);
    }
}
