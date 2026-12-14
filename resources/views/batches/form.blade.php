@extends('layout')

@section('content')
    @if ($batch->id)
        <h1>Labot partiju</h1>
        <form method="POST" action="/admin/batches/{{ $batch->id }}" class="box">
        @method('PUT')
    @else
        <h1>Jauna partija</h1>
        <form method="POST" action="/admin/batches" class="box">
    @endif
        @csrf

        <label>Produkts</label>
        <select name="product_id" required>
            @foreach ($products as $product)
                <option value="{{ $product->id }}" @selected(old('product_id', $batch->product_id) == $product->id)>
                    {{ $product->name }}
                </option>
            @endforeach
        </select>

        <label>Partijas numurs</label>
        <input name="number" value="{{ old('number', $batch->number) }}" placeholder="K-2026-011" required>

        <label>Ražošanas datums</label>
        <input type="date" name="produced_at" value="{{ old('produced_at', $batch->produced_at) }}" required>

        <label>Daudzums (litri)</label>
        <input type="number" name="liters" value="{{ old('liters', $batch->liters) }}" required>

        <label>Statuss</label>
        <select name="status" required>
            @foreach (App\Models\Batch::STATUSES as $status)
                <option @selected(old('status', $batch->status) == $status)>{{ $status }}</option>
            @endforeach
        </select>

        <label>Piezīmes</label>
        <textarea name="notes" rows="3">{{ old('notes', $batch->notes) }}</textarea>

        <button>Saglabāt</button>
    </form>
@endsection
