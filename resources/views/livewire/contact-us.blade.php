{{-- <body class="bg-gray-100 flex items-center justify-center min-h-screen"> --}}
    <div class="bg-white p-8 rounded-lg shadow-lg w-full max-w-md">
        <h1 class="text-2xl font-bold mb-4 text-center">Contact Us</h1>
        <p class="text-gray-600 text-center mb-6">
            Got a technical issue? Want to send feedback about a beta feature? Need details about our Business plan? Let us know.
        </p>
        @if (session('success'))
        <div class="bg-white p-2 rounded-lg shadow-lg max-w-sm w-full mb-6">
            <div class="flex items-center">
                <div class="bg-green-500 text-white rounded-full p-2">
                    <i class="fas fa-check"></i>
                </div>
                <div class="ml-4">
                    <h2 class="text-lg font-semibold text-gray-800">Success!</h2>
                    <p class="text-gray-600">Your operation was completed successfully.</p>
                </div>
            </div>
        </div>
        @endif
        <form wire:submit="submitForm" action="#">
            <div class="mb-4">
                <label class="block text-gray-700 mb-2" for="email">Your email</label>
                <input wire:model="form.email" class="w-full px-3 py-2 border border-gray-300 rounded-lg" type="email" id="email" name="email" required>
                @error('form.email')
                <span class="text-red-200">{{ $message }}</span>
                @enderror
            </div>
            <div class="mb-4">
                <label class="block text-gray-700 mb-2" for="subject">Subject</label>
                <input wire:model="form.subject" class="w-full px-3 py-2 border border-gray-300 rounded-lg" type="text" id="subject" name="subject" required>
                @error('form.subject')
                    <span>{{ $message }}</span>
                @enderror
            </div>
            <div class="mb-4">
                <label class="block text-gray-700 mb-2" for="message">Your message</label>
                <textarea wire:model="form.message" class="w-full px-3 py-2 border border-gray-300 rounded-lg" id="message" name="message" rows="4" required></textarea>
                @error('form.message')
                <span>{{ $message }}</span>
                @enderror
            </div>
            <div class="text-center">
                <button wire:loading.att="disable" class="bg-green-500 text-white px-4 py-2 rounded-lg hover:bg-green-600">Send message</button>
            </div>
        </form>
    </div>
