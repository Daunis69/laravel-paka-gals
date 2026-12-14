@extends('layout')

@section('content')
    <h1>Pieteikšanās</h1>

    <form method="POST" action="/login" class="box">
        @csrf
        <label>E-pasts</label>
        <input type="email" name="email" value="{{ old('email') }}" required>

        <label>Parole</label>
        <input type="password" name="password" required>

        <button>Pieteikties</button>
    </form>
@endsection
