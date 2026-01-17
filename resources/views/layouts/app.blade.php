<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Dubai Rent A Car</title>
    @vite(['resources/css/app.css','resources/js/app.js'])
</head>
<a href="https://wa.me/971000000000"
   class="fixed bottom-6 right-6 bg-green-500 text-white px-4 py-3 rounded-full shadow-lg">
    WhatsApp
</a>

<body class="bg-gray-100 text-gray-900">

    @include('components.navbar')

    <main>
        @yield('content')
    </main>

</body>
</html>
