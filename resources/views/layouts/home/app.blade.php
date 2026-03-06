<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    @vite('resources/css/app.css')
    @livewireStyles
    <title>My Blog</title>
</head>
<body>
    <main>
        @yield("main")
    </main>
    @livewireScripts
    @stack("script")
</body>
</html>