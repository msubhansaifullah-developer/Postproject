<button 
    wire:click="toggleLike"
    wire:loading.attr="disabled"
    @class([
        'flex items-center space-x-3 hover:scale-105 transition-all group focus:outline-none focus:ring-4 focus:ring-red-200 rounded-xl px-4 py-2',
        'text-red-600' => $liked,
        'text-gray-400' => !$liked,
    ])
>
    <svg 
        @class([
            'w-7 h-7 transition-all group-hover:scale-110',
            'fill-current' => $liked,
            'fill-none' => !$liked,
        ])
        stroke="currentColor" 
        viewBox="0 0 24 24" 
        xmlns="http://www.w3.org/2000/svg"
    >
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
              d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/>
    </svg>

    <span class="font-bold text-xl">{{ $likesCount }}</span>
    <span>{{$feedback}}</span>

    {{-- <div wire:loading wire:target="toggleLike" class="ml-2">
        <svg class="animate-spin h-5 w-5 text-red-600" fill="none" viewBox="0 0 24 24">
            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
        </svg>
    </div> --}}
</button>