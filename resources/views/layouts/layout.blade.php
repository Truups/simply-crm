<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    @vite(['resources/css/app.css', 'resources/js/app.js']) 
    <title>User list</title>
</head>
<body>
    <x-sidebar/>

    <main id="main-content" class="app-main min-h-screen">
        @yield('content')
    </main>

    @yield('modal-content')
    @yield('modal-delete')
</body>
</html>