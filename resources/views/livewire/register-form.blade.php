<div class="mt-10 p-5 mx-auto sm:w-full sm:max-w-sm shadow border-teal-500 border-t-2" 
wire:keydown.shift.space.right.window="create"
wire:keydown.right.window.debounce.100ms="create">
    <div class="flex">
        <h2 class="text-center font-semibold text-2x text-gray-800 mb-5">Create new account</h2>
    </div>
    @if (session('success'))
        <span class="text-green-500">{{ session('success') }}</span>
    @endif
    <form wire:submit.prevent="create">
           
        <label class="mt-3 block text-sm font-medium leading-6 text-gray-900">Name</label>
        <input wire:model='name' type="text" id="name" placeholder="name.." class="ring-1 ring-inset ring-gray-300 bg-gray-100 text-gray-900 text-sm rounded block w-full pt-2 pb-2">
        @error('name')
            <span class="text-red-500 text-xs">{{ $message }}</span>
        @enderror
        
        <label class="mt-3 block text-sm font-medium leading-6 text-gray-900">email</label>
        <input wire:model='email' type="email" id="email" placeholder="email.." class="ring-1 ring-inset ring-gray-300 bg-gray-100 text-gray-900 text-sm rounded block w-full pt-2 pb-2">
        @error('email')
            <span class="text-red-500 text-xs">{{ $message }}</span>
        @enderror
        
        <label class="mt-3 block text-sm font-medium leading-6 text-gray-900">password</label>
        <input wire:model='password' type="password" id="password" placeholder="password.." class="ring-1 ring-inset ring-gray-300 bg-gray-100 text-gray-900 text-sm rounded block w-full pt-2 pb-2">
        @error('password')
            <span class="text-red-500 text-xs">{{ $message }}</span>
        @enderror

        <label class="mt-3 block text-sm font-medium leading-6 text-gray-900">profile picture</label>
        <input wire:model='image' accept="image/png, image/jpeg" type="file" id="image" placeholder="image.." class="ring-1 ring-inset ring-gray-300 bg-gray-100 text-gray-900 text-sm rounded block w-full pt-2 pb-2">
        @error('image')
            <span class="text-red-500 text-xs">{{ $message }}</span>
        @enderror

        @if ($image)
            <img class="rounded w-10 h-10 mt-5 block" src="{{ $image->temporaryUrl() }}" alt="">
        @endif

        <div wire:loading wire:target="create">
            <span class="text-green-500">Uploading...</span>
        </div>

        <div wire:loading.delay.longest>
            <span class="text-green-500">Sending...</span>
        </div>

        <button type="button" @click="$dispatch('user-created', 123)" class="block mt-3 px-4 py-2 bg-teal-500 text-white font-semibold rounded hover:bg-teal-600">Reload List</button>

        <button wire:loading.class.remove="bg-blue-500" wire:loading.attr="disabled" type="submit" class="block mt-3 px-4 py-2 bg-teal-500 text-white font-semibold rounded hover:bg-teal-600">Create +</button>
    </form>

    
</div>