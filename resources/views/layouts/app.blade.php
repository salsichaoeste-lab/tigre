<!doctype html>
<html lang="pt-BR">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    @stack('styles')
    <meta name="csrf-token" content="{{ csrf_token() }}">
</head>
<body>
    @include('components.header')

    <main>
        @yield('content')
    </main>

    @include('components.footer')

    {{-- Expor estado de autenticação para o JS --}}
    @auth
        <script>
            window.App = {
                authenticated: true,
                user: {
                    id: {{ auth()->user()->id }},
                    name: {!! json_encode(auth()->user()->name) !!},
                    email: {!! json_encode(auth()->user()->email) !!}
                }
            };
        </script>
    @else
        <script>
            window.App = { authenticated: false };
        </script>
    @endauth

    <script src="{{ asset('js/app.js') }}" defer></script>
    @stack('scripts')
</body>
</html>
