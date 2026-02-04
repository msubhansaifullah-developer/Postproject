<input {{ $attributes->merge
(['class' => 'w-full px-4 py-2 border rounded-lg focus:outline-none ']) }}
 type="{{ $type ?? 'text' }}" />