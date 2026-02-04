
<x-layout>
    <x-slot name="title">
        Add New Post
    </x-slot>
    
    <div x-data="{open: false}">
        {{ $button }}
   
    <div  style="display: none" x-show="open" x-cloak @keydown.escape.window="open = false"
        class="fixed inset-0 z-50 flex items-center justify-center d-none bg-transparent bg-opacity-50 p-4">
        <div @click.outside="open = false"
            class="relative bg-white rounded-lg shadow-lg w-full max-w-lg p-6">
            <!-- Close icon -->
            <button @click="open = false"
                class="absolute top-3 right-3 text-gray-400 hover:text-gray-600" type="button" >
                ✕
            </button>

            <h2 class="text-xl font-semibold mb-4">Add New Post</h2>

            <form  action={{route('storepost')}} method="post" enctype="multipart/form-data">
                @csrf

                <div class="mb-3">
                    <label class="block text-sm font-medium">Title</label>
                    <input
                        type="text"
                        name="title"
                        class="w-full border rounded p-2"required>
                </div>

                <div class="mb-4">
                    <label class="block text-sm font-medium">Content</label>
                    <textarea name="description"
                        rows="4" class="w-full border rounded p-2" required></textarea>
                </div>
                <div class="mb-4">
                    <label class="block text-sm font-medium">Upload Image </label>
                    <input type="file"
                        name="postimage"
                        class="w-full border rounded p-2" >
                </div>

                <div class="flex justify-end gap-2">
                    <button type="button" @click="open = false"
                        class="border px-4 py-2 rounded">
                        Cancel
                    </button>

                    <button
                        type="submit"
                        class="bg-blue-600 text-white px-4 py-2 rounded">
                        Publish
                    </button>
                </div>
            </form>
        </div>
    </div>
     </div>
</x-layout>
