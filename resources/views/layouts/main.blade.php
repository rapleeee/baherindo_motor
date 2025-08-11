<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Baherindo Motor')</title>
    @vite('resources/css/app.css')
    <script src="https://kit.fontawesome.com/your-kit.js" crossorigin="anonymous"></script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css">
</head>
<body>
    @include('layouts.navbar')
    <div>
        @yield('content')
    </div>
    @include('layouts.footer')
</body>
</html>