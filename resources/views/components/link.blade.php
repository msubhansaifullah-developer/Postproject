@props(['href'=>'#'])
<a href="{{ $href }}" {{ $attributes->merge(['class' => 'text-blue-600 ']) }}>
    {{ $slot }}
</a>