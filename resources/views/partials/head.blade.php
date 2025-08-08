<meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>{{ $title ?? config('app.name') }}</title>
    
    {{-- fonts --}}

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Raleway:ital,wght@0,100..900;1,100..900&display=swap" rel="stylesheet">

    {{-- Metro UI --}}
    <link rel="stylesheet" href="{{ asset('css/metro_dev.css')}}"/>
    <link rel="stylesheet" href="{{ asset('css/icons.css')}}"/>
    <link rel="stylesheet" href="{{ asset('css/styles.css')}}"/>
    
    {{-- Livewire styles --}}
    @livewireStyles