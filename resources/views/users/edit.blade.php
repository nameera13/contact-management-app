<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Edit Role') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    
                    {{-- Title --}}
                    <h3 class="text-xl font-bold mb-4">{{ __('Change Role for:') }} {{ $user->name }}</h3>

                    {{-- Update Form --}}
                    <form method="POST" action="{{ route('users.update', $user) }}">
                        @csrf
                        @method('PUT')

                        <div>
                            {{-- Label --}}
                            <x-input-label for="role_id" :value="__('Select New Role')" />
                            
                            {{-- Role Selection Dropdown Menu --}}
                            <select id="role_id" name="role_id" 
                                class="border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm mt-1 block w-full"
                                required>
                                
                                @foreach ($roles as $role)
                                    <option value="{{ $role->id }}" 
                                        {{-- Pre-select the user's current role --}}
                                        {{ old('role_id', $user->role_id) == $role->id ? 'selected' : '' }}>
                                        
                                        {{ $role->name }}
                                    </option>
                                @endforeach
                            </select>

                            {{-- Validation Error --}}
                            <x-input-error class="mt-2" :messages="$errors->get('role_id')" />
                        </div>

                        <div class="flex items-center justify-end mt-4 gap-4">
                            <a href="{{ route('users.index') }}" class="text-gray-600 hover:text-gray-900 mr-4">
                                {{ __('Cancel') }}
                            </a>
                            <x-primary-button>
                                {{ __('Update Role') }}
                            </x-primary-button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>