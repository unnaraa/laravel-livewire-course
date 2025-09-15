{{-- <div wire:poll.visible.1s class="bg-white shadow-md rounded-lg p-6 w-screen">
    <h2 class="text-xl font-semibold mb-4">Users List</h2>
    <table class="min-w-full bg-white">
        <thead>
            <tr>
                <th class="py-2 px-4 border-b border-gray-200 text-left text-sm font-semibold text-gray-600">NAME</th>
                <th class="py-2 px-4 border-b border-gray-200 text-left text-sm font-semibold text-gray-600">EMAIL</th>
                <th class="py-2 px-4 border-b border-gray-200 text-left text-sm font-semibold text-gray-600">JOINED</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($users as $user)
                <tr>
                    <td class="py-2 px-4 border-b border-gray-200 text-sm text-gray-700">{{ $user->name }}</td>
                    <td class="py-2 px-4 border-b border-gray-200 text-sm text-gray-700">{{ $user->email }}</td>
                    <td class="py-2 px-4 border-b border-gray-200 text-sm text-gray-700">{{ $user->created_at->format('Y-m-d H:i:s') }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
    <div class="mt-4">
        {{ $users->links() }}
    </div>
</div> --}}

{{-- Part 11 --}}

<div class="bg-white shadow-md rounded-lg p-6 w-[50vw] max-w-4xl mx-auto  flex flex-col">
    <div class="flex justify-between items-center mb-4">
        <h1 class="text-2xl font-semibold">Users List</h1>
    </div>
    <input wire:model.live.debounce.300ms="search" type="text" placeholder="Search..."
        class="ring-1 ring-inset ring-gray-300 bg-gray-100 text-gray-900 text-sm rounded pt-2 py-2 pl-4 pr-5 w-full">

    <div class="flex-1 mt-4 overflow-y-auto">
        @if(count($this->users) > 0)
            <ul>
                @foreach ($this->users as $user)
                    <li class="divide-y flex items-center justify-between py-4 border-b border-gray-200">
                        <div>
                            <p class="text-gray-800 font-medium">{{ $user->name }}</p>
                            <p class="text-sm text-gray-500">{{ $user->email }}</p>
                        </div>
                        <button class="bg-teal-500 text-white px-4 py-2 rounded-full text-sm hover:bg-teal-600">View</button>
                    </li>
                @endforeach
            </ul>
        @else
            <div class="flex justify-center items-center h-full">
                <p class="text-gray-500 text-lg">No users found</p>
            </div>
        @endif
    </div>
</div>




















{{-- <div class="w-4/5 max-w-3xl mx-auto mt-10">
    <div class="flex justify-between items-center mb-4">
        <h1 class="text-2xl font-semibold text-gray-800">Users List</h1>
    </div>
    <input type="text" placeholder="search.. " class="ring-1 ring-inset ring-gray-300 text-gray-900 text-sm rounded pt-2 py-2 pl-4 pr-5">
    <button wire:click="update" type="button" class="block mt-3 px-4 py-2 bg-teal-500 rounded text-white">Search</button>
    <div class="divide-y divide-gray-200 bg-white shadow-lg rounded-lg p-6">
        @foreach ($users as $user)
        <div class="flex justify-between items-center py-4">
            <div class="">
                <p class="text-gray-800 font-medium">{{ $user->name }}</p>
                <p class="text-gray-500 text-sm">{{ $user->email }}</p>
            </div>
            <button class="bg-teal-500 text-white px-4 py-1 rounded-full text-sm font-medium hover:bg-teal-600 transition">View</button>
        </div>
        @endforeach
    </div>
</div> --}}
