@extends('layout')

@section('content')
    {{-- ja produktam ir id, tad to labojam, citādi veidojam jaunu --}}
    @if ($product->id)
        <h1>Labot produktu</h1>
        <form method="POST" action="/admin/products/{{ $product->id }}" enctype="multipart/form-data" class="box">
        @method('PUT')
    @else
        <h1>Jauns produkts</h1>
        <form method="POST" action="/admin/products" enctype="multipart/form-data" class="box">
    @endif
        @csrf

        <label>Nosaukums</label>
        <input name="name" value="{{ old('name', $product->name) }}" required>

        <label>Veids</label>
        <input name="type" value="{{ old('type', $product->type) }}" required>

        <label>Alkohols (%)</label>
        <input type="number" step="0.1" name="alcohol" value="{{ old('alcohol', $product->alcohol) }}" required>

        <label>Apraksts</label>
        <textarea name="description" rows="4">{{ old('description', $product->description) }}</textarea>

        <label>Attēls</label>
        @if ($product->image)
            <img src="{{ $product->image_url }}" alt="" height="80">
        @endif
        <input type="file" name="image" accept="image/*">

        <button>Saglabāt</button>
    </form>
@endsection
