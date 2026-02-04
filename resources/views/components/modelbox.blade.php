<style>
[x-cloak]{
    display: none !important;
}
</style>
<div x-data="{ isModalOpen: false }">
     <button @click="isModalOpen = true"  class=" text-blue-600 font-medium">
            Add comment
        </button>
    <div x-show="isModalOpen"  x-transition.opacity x-cloak
        class="fixed inset-0  bg-opacity-50 flex items-center justify-center p-4 z-50">
            
        <div @click.away="isModalOpen = false" x-show="isModalOpen" x-transition.scale.90
                 class="bg-white rounded-xl shadow-2xl max-w-lg w-full p-6 relative">
                
                <button @click="isModalOpen = false" 
                        class="absolute top-4 right-4 text-gray-400 hover:text-gray-600 text-2xl font-bold">
                    &times;
                </button>
                <p class="text-black mb-6 flex items-center ">
                    You need to be logged in to add a comment.
                </p>
                <a href="{{ route('login') }}" class="text-blue-600 hover:underline">Login here</a>

                <div class="flex justify-end">
                    <button @click="isModalOpen = false" 
                            class="bg-red-500 text-white px-4 py-2 rounded hover:bg-red-600 transition">
                        Close
                    </button>
                </div>
            </div>
        </div>
    </div>