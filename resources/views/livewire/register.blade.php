<div class="max-w-md mx-auto mt-20 p-6 bg-slate-600 border rounded-lg shadow-lg">
    <h2 class="text-2xl font-bold mb-5 text-center text-white">Create Account</h2>

    @if (session()->has('message'))
        <div class="mb-4 p-4 text-xl text-green-700 bg-green-100 rounded-lg border border-green-400">
            {{ session('message') }}
        </div>
    @endif

    <form wire:submit="register">
        <div class="mb-4">
            <label class="block text-white font-medium">Full Name</label>
            <input type="text" wire:model="name" class="w-full px-4 py-2 border rounded-lg @error('name') border-red-500 @enderror">
            @error('name') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
        </div>

        <div class="mb-4">
            <label class="block text-white font-medium">Email Address</label>
            <input type="email" wire:model="email" class="w-full px-4 py-2 border rounded-lg @error('email') border-red-500 @enderror">
            @error('email') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
        </div>

        <div class="mb-4">
            <label class="block text-white font-medium">Password</label>
            <input type="password" wire:model="password" class="w-full px-4 py-2 border rounded-lg @error('password') border-red-500 @enderror">
            @error('password') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
        </div>

        <div class="mb-6">
            <label class="block text-white font-medium">Confirm Password</label>
            <input type="password" wire:model="password_confirmation" class="w-full px-4 py-2 border rounded-lg">
        </div>

        <button type="submit" wire:loading.attr="disabled"
            class="w-2/4 mx-auto bg-green-500 text-white font-bold py-2 px-4 rounded-lg hover:bg-green-600 transition duration-200 flex items-center justify-center disabled:opacity-50">
            <span wire:loading.remove wire:target="register">Register Now</span>
            <span wire:loading wire:target="register" class="flex items-center">
                <svg class="animate-spin -ml-1 mr-3 h-5 w-5 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                </svg>
                Processing...
            </span>
        </button>
    </form>
</div>