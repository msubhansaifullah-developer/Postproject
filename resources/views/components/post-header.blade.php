<x-layout>
    <x-slot name="title">
        All Posts
    </x-slot>
<div class="max-w-4xl mx-auto mt-6 flex items-center justify-between px-6">
    <div class="flex-1 bg-black bg-gradient-to-r from-gray-900 to-gray-800 rounded-lg px-6 py-4 flex items-center justify-between">
        <h1 class="text-white text-lg font-semibold">All Posts</h1>

        {{-- <x-link href="{{ route('addpost') }}" class="ml-4 px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">
            Add New
             Post
        </x-link> --}}
       <x-addpost>
        <x-slot name="button">
            @auth
            <button @click="open = true" class="ml-4 px-4 py-2 bg-blue-600 text-white rounded-xl hover:bg-blue-700">
                Add New Post
            </button>
                @else
                <x-link href="{{ route('login') }}" class="ml-4 px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">
                Login to Add Post
                </x-link>
               
            @endauth
              
        </x-slot>
        </x-addpost>
        
    </div>

    <div class="ml-6 space-x-4 whitespace-nowrap">
        @guest
            <a href="{{ route('login') }}"
               class="px-4 py-2 text-sm border border-blue-600 text-blue-600 rounded hover:bg-blue-50">
                Sign In
            </a>
            <a href="{{ route('register') }}"
               class="px-4 py-2 text-sm bg-blue-600 text-white rounded hover:bg-blue-700">
                Sign Up
            </a>
        @endguest

        @auth
            <form action="{{ route('logout') }}" method="POST" class="inline">
                @csrf
                <button class="px-4 py-2 bg-red-600 text-white rounded hover:bg-red-700">
                    Logout
                </button>
            </form>
        @endauth
    </div>
</div>
<script>
    
     document.addEventListener('alpine:init', () => {
            Alpine.store('modalBox', () => ({
                open: false,
                openModel() {
                    this.open = true;
                },closeModel() {
                    this.open = false;
                }
            }));
        });
</script>
</x-layout>