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