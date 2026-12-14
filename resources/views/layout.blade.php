<!DOCTYPE html>
<html lang="lv">
<head>
    <meta charset="UTF-8">
    <title>KEO rūpnīca — admin</title>
    <link rel="stylesheet" href="/css/admin.css">
</head>
<body>
    <header>
        <b>KEO rūpnīca</b>
        @auth
            <nav>
                <a href="/admin/products">Produkti</a>
                <a href="/admin/batches">Partijas</a>
                <form method="POST" action="/logout">
                    @csrf
                    <button>Iziet</button>
                </form>
            </nav>
        @endauth
    </header>

    <main>
        @if (session('message'))
            <p class="message">{{ session('message') }}</p>
        @endif

        @if ($errors->any())
            <ul class="errors">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        @endif

        @yield('content')
    </main>
</body>
</html>
