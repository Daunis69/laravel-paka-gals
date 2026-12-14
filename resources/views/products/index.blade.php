@extends('layout')

@section('content')
    <h1>Produkti</h1>
    <a href="/admin/products/create" class="button">+ Jauns produkts</a>

    <table>
        <tr>
            <th>Attēls</th>
            <th>Nosaukums</th>
            <th>Veids</th>
            <th>Alkohols</th>
            <th></th>
        </tr>
        @foreach ($products as $product)
            <tr>
                <td>
                    @if ($product->image)
                        <img src="{{ $product->image_url }}" alt="">
                    @endif
                </td>
                <td>{{ $product->name }}</td>
                <td>{{ $product->type }}</td>
                <td>{{ $product->alcohol }}%</td>
                <td>
                    <a href="/admin/products/{{ $product->id }}/edit">Labot</a>
                    <form method="POST" action="/admin/products/{{ $product->id }}" onsubmit="return confirm('Dzēst produktu un visas tā partijas?')">
                        @csrf
                        @method('DELETE')
                        <button class="delete">Dzēst</button>
                    </form>
                </td>
            </tr>
        @endforeach
    </table>
@endsection
