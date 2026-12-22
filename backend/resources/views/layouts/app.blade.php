<!DOCTYPE html>
<html lang="en">

<head>

    @vite(['resources/css/app.css','resources/js/app.js'])

</head>

<body class="bg-gray-100">

<div class="flex">

    @include('layouts.sidebar')

    <div class="flex-1">

        @include('layouts.navbar')

        <main class="p-8">

            @yield('content')

        </main>

    </div>

</div>

</body>
</html>