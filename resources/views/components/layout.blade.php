<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Document</title>

    @vite('resources/css/app.css')
</head>
<body>
    <header>
        <nav>
            <a href="/"><h1>Aviation Society</h1></a>
            <a href="/events"><h3>Events</h3></a>
            <a href="/members"><h3>Members</h3></a>
            <a href="/login"><h5>login</h5></a>
        </nav>
    </header>

    <main>
        {{ $slot }}
    </main>
</body>
</html>
