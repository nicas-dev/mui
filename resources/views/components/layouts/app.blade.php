<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    @include('partials.head')
    <style>
        body {
            font-family: 'Raleway', sans-serif;            
        }
    </style>
</head>
<body>
    
    {{ $slot }}

    {{-- Livewire scripts --}}
    @livewireScripts
    <script src="{{ asset('js/metro_dev.js')}}"></script>
</body>
</html>