<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Workshop 2')</title>
</head>
<body>
    @if(session('success'))
        <div>
            <p>{{ session('success') }}</p>
        </div>
    @endif

    @yield('content')
</body>
</html>