<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Contact Management') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            {{-- Optional: Add a section for session success/error messages --}}
            @if (session('success'))
                <div class="mb-4 p-4 bg-white border-l-4 border-white-500 text-green-700 rounded-lg">
                    {{ session('success') }}
                </div>
            @endif

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    
                    {{-- Header Section with RBAC Title and Add Button --}}
                    <div class="flex justify-between items-center mb-6">
                        <h3 class="text-2xl font-bold">
                            @if (Auth::user()->role && Auth::user()->role->name === 'Admin')
                                All System Contacts
                            @else
                                Contacts
                            @endif
                        </h3>
                        
                        {{-- Add Contact Button (Already styled as a button) --}}
                        <a href="{{ route('contacts.create') }}" class="bg-indigo-600 hover:bg-indigo-700 text-dark font-bold py-2 px-4 rounded-lg transition duration-150 shadow-md">
                            + Add New Contact
                        </a>
                    </div>
                    
                    @if ($contacts->isEmpty())
                        <div class="p-4 bg-yellow-100 border-l-4 border-yellow-500 text-yellow-700">
                            No contacts found. Start by adding a new one!
                        </div>
                    @else
                        {{-- Contacts Table (Utilizing full width) --}}
                        <div class="overflow-x-auto">
                            <table class="min-w-full divide-y divide-gray-200">
                                <thead class="bg-gray-50">
                                    <tr>
                                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Name</th>
                                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Email</th>
                                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Phone</th>
                                        @if (Auth::user()->role && Auth::user()->role->name === 'Admin')
                                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Owner</th>
                                        @endif
                                        <th scope="col" class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                                    </tr>
                                </thead>
                                <tbody class="bg-white divide-y divide-gray-200">
                                    @foreach ($contacts as $contact)
                                        <tr>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">{{ $contact->name }}</td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $contact->email }}</td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $contact->phone }}</td>
                                            @if (Auth::user()->role && Auth::user()->role->name === 'Admin')
                                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                                    {{ $contact->user->name }}
                                                </td>
                                            @endif
                                            <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium flex items-center justify-end gap-4">
                                                
                                                {{-- Action Buttons (Edit and Delete next to each other) --}}
                                                <a href="{{ route('contacts.edit', $contact) }}" class="text-indigo-600 hover:text-indigo-900 mr-4">
                                                    Edit
                                                </a>

                                                <form action="{{ route('contacts.destroy', $contact) }}" method="POST" class="inline">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="text-red-600 hover:text-red-900" onclick="return confirm('Are you sure you want to delete this contact?')">
                                                        Delete
                                                    </button>
                                                </form> 
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>