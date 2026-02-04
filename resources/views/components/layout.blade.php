<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'Document' }}</title>
    <link rel="stylesheet" href="{{asset('css/style.css')}}">
     @vite(['resources/css/app.css', 'resources/js/app.js'])
    {{-- <style>
        [cloak]{ display:none !important;
             }
    </style> --}}
    @livewireStyles()
</head>
<body class="antialiased">
    {{ $slot }}
<script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
@livewireScriptConfig()
</body>
</html>
