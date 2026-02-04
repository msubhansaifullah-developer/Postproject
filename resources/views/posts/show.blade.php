<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
    @livewireStyles()
     @vite(['resources/css/app.css', 'resources/js/app.js'])

</head>
<body>
<x-post-header/>
    @foreach($post as $post)
    <livewire:ShowPost :post="$post" /> 
    @endforeach
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <script src="{{asset('js/posts.js')}}"></script>
@livewireScriptConfig()
</body>
</html>
   
