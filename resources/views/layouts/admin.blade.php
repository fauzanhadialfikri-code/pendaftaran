<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PSB Online</title>

    @vite(['resources/css/app.css','resources/js/app.js'])

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <link rel="stylesheet"
          href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css">
</head>

<body class="bg-gray-100">

<div class="flex min-h-screen">

    @include('partials.sidebar')

    <div class="flex-1 overflow-x-auto">

        @include('partials.navbar')

        <main class="p-6">

            @yield('content')

        </main>

        @include('partials.footer')

    </div>

</div>

</body>
</html>