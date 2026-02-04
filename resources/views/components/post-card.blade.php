@props(['post'])
<x-layout :title="$post->title">

<div class="post-card max-w-4xl mx-auto mt-10 bg-white rounded-2xl shadow-xl overflow-hidden border border-gray-200" 
     id="post-{{ $post->id }}"
     x-data="postComponent({{ $post->id }}, '{{ addslashes($post->title) }}', {{ auth()->check() && $post->likes()->where('user_id', auth()->id())->exists() ? 'true' : 'false' }}, {{ $post->likes()->count() }})">

    <!-- Hero Image -->
    <div class="relative h-64 md:h-70 overflow-hidden">
        @if($post->documents->count() > 0)
            <div class="w-full h-full">
                @foreach($post->documents as $document)
                    @if($document->isImage())
                        <img src="{{ $document->url }}" 
                             alt="{{ $document->file_name }}" 
                             class="w-full h-full object-cover transition-transform duration-700 hover:scale-105">
                        @break
                    @endif
                @endforeach
            </div>
        @endif

        <div class="absolute inset-0 bg-gradient-to-t from-black/70 via-black/20 to-transparent"></div>
        <div class="absolute bottom-8 left-8 text-white max-w-3xl">
            <h1 class="text-4xl md:text-5xl font-bold drop-shadow-2xl">{{ $post->title }}</h1>
        </div>
    </div>

    <!-- Meta & Actions -->
    <div class="px-8 py-3 flex flex-col md:flex-row md:items-center md:justify-between gap-6">
        <div class="flex items-center space-x-4">
            <img src="https://ui-avatars.com/api/?name={{ urlencode($post->user->name ?? 'Author') }}&background=6366f1&color=fff" 
                 class="w-12 h-12 rounded-full ring-4 ring-indigo-100">
            <div>
                <p class="font-semibold text-gray-900">{{ $post->user->name ?? 'Author' }}</p>
                <p class="text-sm text-gray-500">{{ $post->created_at->diffForHumans() }}</p>
            </div>
        </div>

        <div class="flex items-center space-x-8">
            <!-- Like Button -->
            <button @click="toggleLike()"
                    :disabled="loading"
                    :class="liked ? 'text-red-600' : 'text-gray-400', loading ? 'opacity-60' : ''"
                    class="flex items-center space-x-3 hover:scale-105 transition-all group focus:outline-none focus:ring-4 focus:ring-red-200 rounded-xl px-4 py-2"
                    aria-label="Like">
                
                <svg class="w-7 h-7 transition-all group-hover:scale-110"
                     :class="{ 'fill-red-600 animate-pulse': loading, 'fill-red-600': liked && !loading }"
                     fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                          d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/>
                </svg>

                <span x-text="likesCount" class="font-bold text-xl"></span>

                <template x-if="loading">
                    <svg class="animate-spin h-5 w-5 text-red-600" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                    </svg>
                </template>
            </button>

            <!-- Share Button -->
            <button @click="share()" 
                    class="flex items-center space-x-2 text-indigo-600 hover:text-indigo-800 transition font-medium px-4 py-2 rounded-xl hover:bg-indigo-50 focus:outline-none focus:ring-4 focus:ring-indigo-200">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                          d="M8.684 13.342C7.843 12.501 7 11.5 7 10.5c0-2.485 2.015-4.5 4.5-4.5 1.039 0 2 .338 2.827.915M15.316 10.658C16.157 11.499 17 12.5 17 13.5c0 2.485-2.015-4.5-4.5 4.5-1.039 0-2-.338-2.827-.915M12 18v4m-4-4h8"/>
                </svg>
                <span class="font-medium">Share</span>
            </button>
        </div>
    </div>

    <!-- Feedback Toast -->
    <div class="px-8 pb-4 text-end">
        <div x-show="feedback" 
             x-transition:enter="transition ease-out duration-300"
             x-transition:enter-start="opacity-0 scale-95"
             x-transition:enter-end="opacity-100 scale-100"
             x-transition:leave="transition ease-in duration-200"
             x-transition:leave-end="opacity-0 scale-95"
             x-text="feedback"
             class="text-center text-sm font-semibold text-green-800 bg-green-100 px-6 py-3 rounded-full shadow-md inline-block">
        </div>
    </div>

    <!-- Post Content -->
    <div class="px-8 py-3 prose prose-lg max-w-none text-gray-700">
        
        {{ $post->content }}
    </div>

    <!-- Comments Section -->
    <div class="px-8 py-2 border-t border-gray-200 bg-gray-50/50" 
         x-data="{ showCommentBox: false, showComments: false }">

        <div class="flex justify-between items-center mb-6">
            @auth
                <button @click="showCommentBox = !showCommentBox; if(showCommentBox) showComments = true;"
                        class="text-indigo-600 font-semibold hover:underline text-md">
                    Add Comment
                </button>
            @else
                
                <x-modelbox />
            @endauth

            <button @click="showComments = !showComments"
                    class="text-indigo-600 font-semibold hover:underline text-lg">
                <span x-text="showComments ? 'Hide Comments' : 'See All Comments'"></span>
                ({{ $post->comments->count() }})
            </button>
        </div>

        <!-- Add Comment Form -->
        @auth
        <div x-show="showCommentBox" 
             x-transition:enter="transition ease-out duration-300"
             x-transition:enter-start="opacity-0 -translate-y-4"
             x-transition:enter-end=" opacity-100 translate-y-0"
             class="mb-8 p-3 bg-white rounded-2xl shadow-md border border-gray-200">

            <div class="flex justify-between items-center mb-4">
                <h3 class="text-xl font-bold text-gray-800">Write a Comment</h3>
                <button @click="showCommentBox = false" class="text-gray-500 hover:text-gray-700 text-2xl">&times;</button>
            </div>

            <form action="{{ route('storecomment', $post->id) }}" method="POST">
                @csrf
                <textarea name="comment" 
                          class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-4 focus:ring-indigo-200 focus:border-indigo-500 outline-none resize-none transition"
                          rows="4" 
                          placeholder="Share your thoughts..." 
                          required></textarea>
                <div class="mt-4 flex justify-end">
                    <button type="submit" 
                            class="bg-indigo-600 text-white font-semibold px-8 py-3 rounded-xl hover:bg-indigo-700 transition shadow-lg">
                        Post Comment
                    </button>
                </div>
            </form>
        </div>
        @endauth

        <!-- Comments List -->
        <div x-show="showComments" 
             x-transition:enter="transition ease-out duration-400"
             x-transition:enter-start="opacity-0"
             x-transition:enter-end="opacity-100"
             class="space-y-6">

            @forelse($post->comments as $comment)
                <div class="bg-white p-3 rounded-2xl shadow-md border border-gray-200 hover:shadow-lg transition">
                    <div class="flex items-start gap-4">
                        <img src="https://ui-avatars.com/api/?name={{ urlencode($comment->user->name) }}&background=6366f1&color=fff" 
                             class="w-12 h-12 rounded-full ring-4 ring-indigo-100">
                        <div class="flex-1">
                            <div class="flex items-center justify-between mb-2">
                                <p class="font-bold text-gray-900">{{ $comment->user->name }}</p>
                                <span class="text-sm text-gray-500">{{ $comment->created_at->diffForHumans() }}</span>
                            </div>
                            <p class="text-gray-700 leading-relaxed">{{ $comment->comment }}</p>
                        </div>
                    </div>
                </div>
            @empty
                <p class="text-center text-gray-500 py-6 text-lg italic">No comments yet. Be the first to comment!</p>
            @endforelse
        </div>
    </div>
</div>

<!-- Auto-scroll to post -->


</x-layout>