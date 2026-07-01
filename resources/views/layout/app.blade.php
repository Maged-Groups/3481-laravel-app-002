<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>@yield('page-title')</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

</head>

<body>
    <!-- Success Alert -->
    @if (session('success'))
        <div class="mb-6 p-3 bg-green-100 text-green-700 rounded">
            {{ session('success') }}
        </div>
    @endif

    <!-- Error Alert -->
    @if (session('error'))
        <div class="mb-6 p-3 bg-red-100 text-red-700 rounded">
            {{ session('error') }}
        </div>
    @endif


    @yield('page-content')

    <footer>
        <p>This is the footer</p>
    </footer>
</body>

</html>
