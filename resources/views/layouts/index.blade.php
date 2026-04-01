<!doctype html>
<html>

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>@yield('title')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="stylesheet" href="https://cdn.datatables.net/2.3.7/css/dataTables.dataTables.min.css">
</head>

<body>

    @include('layouts.sidebar')
    <div class="p-4 sm:ml-64">
        <div class="p-4 border-1 border-default border-dashed rounded-base">
            <h2 class="text-4xl font-bold text-heading mb-7">
                @yield('header')
            </h2>
            @yield('content')

        </div>
    </div>

    <script src="{{ asset('plugins/jquer.js') }}"></script>

    <script src="https://cdn.jsdelivr.net/npm/flowbite@4.0.1/dist/flowbite.min.js"></script>
    <script src="https://cdn.datatables.net/2.3.7/js/dataTables.min.js"></script>
    @stack('body-scripts')
</body>

</html>
