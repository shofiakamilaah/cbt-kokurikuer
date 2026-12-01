<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'BERSERI (Bersih, Sehat, Asri)')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="{{ asset('css/kokurikuler.css') }}">
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: '#537E72',
                        forest: '#122B1D',
                        sage: '#90B7BF',
                        olive: '#9CC97F',
                        cream: '#CDDECB',
                        fern: '#122B1D',
                        delft: '#537E72',
                        carolina: '#90B7BF',
                        pistachio: '#9CC97F',
                        beige: '#CDDECB',
                    },
                },
            },
        };
    </script>
</head>
<body id="top" class="app-body flex min-h-screen flex-col justify-between text-slate-800">
    <div class="flex-1">
        <x-app-navbar />
        <main class="app-main mx-auto">
            @include('partials.flash')
            @yield('content')
        </main>
    </div>
    @if(request()->routeIs('home'))
        <x-app-footer />
    @endif
</body>
</html>
