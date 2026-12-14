@extends('layout')

@section('content')
    <h1>Ražošanas partijas</h1>
    <a href="/admin/batches/create" class="button">+ Jauna partija</a>

    <table>
        <tr>
            <th>Numurs</th>
            <th>Produkts</th>
            <th>Datums</th>
            <th>Litri</th>
            <th>Statuss</th>
            <th></th>
        </tr>
        @foreach ($batches as $batch)
            <tr>
                <td>{{ $batch->number }}</td>
                <td>{{ $batch->product->name }}</td>
                <td>{{ $batch->produced_at }}</td>
                <td>{{ $batch->liters }}</td>
                <td>{{ $batch->status }}</td>
                <td>
                    <a href="/admin/batches/{{ $batch->id }}/edit">Labot</a>
                    <form method="POST" action="/admin/batches/{{ $batch->id }}" onsubmit="return confirm('Dzēst partiju?')">
                        @csrf
                        @method('DELETE')
                        <button class="delete">Dzēst</button>
                    </form>
                </td>
            </tr>
        @endforeach
    </table>
@endsection
