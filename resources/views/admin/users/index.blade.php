<x-app-layout>
    <x-slot name="header">
        <div class="w-full flex flex-row items-center justify-between">
            <h2 class="text-xl font-semibold leading-tight text-gray-800 dark:text-gray-200">
                Users
            </h2>
            <div class="flex space-x-3 " x-data="userForm()" x-init="resetForm()">
                <button @click="showCreate = true" class="inline-flex items-center px-4 py-2 bg-blue-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2">
                    <!-- Icono con espacio a la derecha -->
                    <svg class="w-5 h-5 mr-2" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                    </svg>
                    Create User
                </button>
                {{-- modal --}}
                <div x-show="showCreate" class="fixed inset-0 z-50 flex items-center justify-center bg-black bg-opacity-50"
                    x-transition:enter="transition ease-out duration-300"
                    x-transition:enter-start="opacity-0"
                    x-transition:enter-end="opacity-100"
                    x-transition:leave="transition ease-in duration-200"
                    x-transition:leave-start="opacity-100"
                    x-transition:leave-end="opacity-0"
                    {{-- class="fixed inset-0 z-50 flex items-center justify-center bg-black bg-opacity-50" --}}
                    style="display: none;"
                    >
                    <div class="bg-white dark:bg-gray-800 rounded-lg shadow-lg w-full max-w-md p-6">
                        <h2 class="text-lg font-semibold text-gray-800 dark:text-gray-100 mb-4">
                            Add new User to the system!
                        </h2>

                        <x-user-form :action="route('admin.user.store')"/>
                    </div>
                </div>

            </div>
        </div>
    </x-slot>
    <x-section>
        <x-panel>
            <x-user-table-list :users="$users"/>
        </x-panel>
    </x-section>
</x-app-layout>
