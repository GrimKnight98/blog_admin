<x-app-layout>
    <x-slot name="header">
        <div class="w-full flex flex-row items-center justify-between">
            <h2 class="text-x1 font-semibold leading-tight text-gray-800 dark:text-gray-200">
                Categories
            </h2>
            <div class="flex space-x-3" x-data="{ showCreate: false }">
                <button @click="showCreate = true"
                    class="inline-flex items-center px-4 py-2 bg-blue-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2">
                    <!-- Icono con espacio a la derecha -->
                    <svg class="w-5 h-5 mr-2" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                    </svg>
                    Create Category
                </button>

                <a href="" class="inline-flex items-center px-4 py-2 bg-green-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-green-600 focus:ring-offset-2">
                    <!-- Icono con espacio a la derecha -->
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 0 0-3.375-3.375h-1.5A1.125 1.125 0 0 1 13.5 7.125v-1.5a3.375 3.375 0 0 0-3.375-3.375H8.25m.75 12 3 3m0 0 3-3m-3 3v-6m-1.5-9H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 0 0-9-9Z" />
                    </svg>

                        Export data
                </a>
                <!-- Modal para crear categoría -->
                <div x-show="showCreate" class="fixed inset-0 z-50 flex items-center justify-center bg-black bg-opacity-50" style="display: none;">
                    <div class="bg-white dark:bg-gray-800 rounded-lg shadow-lg w-full max-w-md p-6">
                        <h2 class="text-lg font-semibold text-gray-800 dark:text-gray-100 mb-4">
                            Create New Category
                        </h2>
                        <x-category-form :action="route('admin.categories.store')"/>
                        {{-- <form method="POST" action="{{ route('admin.categories.store') }}">
                            @csrf
                            <div class="mb-4">
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-200">Name</label>
                                <input type="text" name="name" class="mt-1 block w-full rounded-md border-gray-300 dark:bg-gray-700 dark:text-white shadow-sm focus:ring-blue-500 focus:border-blue-500 sm:text-sm">
                            </div>
                            <div class="mb-4">
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-200">Slug</label>
                                <input type="text" name="slug" class="mt-1 block w-full rounded-md border-gray-300 dark:bg-gray-700 dark:text-white shadow-sm focus:ring-blue-500 focus:border-blue-500 sm:text-sm">
                            </div>

                            <div class="flex justify-end space-x-2">
                                <button type="button" @click="showCreate = false"
                                    class="px-4 py-2 bg-gray-300 dark:bg-gray-600 text-gray-800 dark:text-white rounded hover:bg-gray-400">
                                    Cancel
                                </button>
                                <button type="submit"
                                    class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded">
                                    Create
                                </button>
                            </div>
                        </form> --}}
                    </div>
                </div>
            </div>
        </div>

    </x-slot>

    <x-section>
        <x-panel>

            {{-- inicio toast --}}
                @if (session('success'))
                    <div
                        x-data="{ show: true }"
                        x-init="setTimeout(() => show = false, 3000)"
                        x-show="show"
                        class="fixed top-5 right-5 px-4 py-2 rounded shadow-md transition
                             bg-green-600 text-white dark:bg-green-400 dark:text-gray-900
                             flex items-center space-x-2">
                             <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                                </svg>

                        <span>{{ session('success') }}</span>
                    </div>
                @endif
            {{-- fin toast --}}


            <div x-data="categorySelection()" class="overflow-x-auto" x-init="() => { showCreate = false }">
                <div class="w-full flex flex-row items-center justify-between">
                    {{-- Barra busqueda front --}}
                    <div class="relative mt-1">
                        <div class="absolute inset-y-0 rtl:inset-r-0 start-0 flex items-center ps-3 pointer-events-none">
                            <svg class="w-4 h-4 text-gray-500 dark:text-gray-400" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 20 20">
                                <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m19 19-4-4m0-7A7 7 0 1 1 1 8a7 7 0 0 1 14 0Z"/>
                            </svg>
                        </div>
                        <input type="text" class="block pt-2 ps-10 text-sm text-gray-900 border border-gray-300 rounded-lg w-80 bg-gray-50 focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500" placeholder="Search for items" x-model="search">
                    </div>
                    {{-- button bulk delete --}}
                    <form action="{{ route('admin.categories.bulk-delete') }}" method="post">
                        @csrf
                        @method('DELETE')
                        <input type="hidden" name="ids" :value="JSON.stringify(selected)">
                        <button type="submit" :disabled="selected.length === 0" class="px-4 py-2 bg-red-600 text-white rounded hover:bg-red-700 disabled:opacity-50 disabled:cursor-not-allowed">
                            Delete Selected
                        </button>
                    </form>

                </div>
                <div class="mb-4">
                </div>
            <table class="w-full text-left table-auto min-w-max" id="categoryTable">
                <thead>
                    <tr>
                        <th class="p-4 border-b border-slate-600 bg-slate-700">
                            <input type="checkbox" class="w-4 h-4 text-blue-600 bg-gray-100 border-gray-300 rounded-sm focus:ring-blue-500 dark:focus:ring-blue-600 dark:ring-offset-gray-800 dark:focus:ring-offset-gray-800 focus:ring-2 dark:bg-gray-700 dark:border-gray-600" @change="toggleAll($event.target)" :checked="selected.length === {{ $categories->count() }}" data-ids="@json($categories->pluck("id"))">
                        </th>
                        <th class="p-4 border-b border-slate-600 bg-slate-700 cursor-pointer" onclick="">
                            <p class="text-sm font-normal leading-none text-slate-300">
                                    <span class="inline-flex items-center text-sm text-gray-700 dark:text-gray-200">
                                        <!-- Ícono -->
                                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 4.5h14.25M3 9h9.75M3 13.5h9.75m4.5-4.5v12m0 0-3.75-3.75M17.25 21 21 17.25" />
                                        </svg>
                                        Category Name
                                    </span>
                            </p>
                        </th>
                        <th class="p-4 border-b border-slate-600 bg-slate-700 cursor-pointer" onclick="">
                            <p class="text-sm font-normal leading-none text-slate-300">
                                    <span class="inline-flex items-center text-sm text-gray-700 dark:text-gray-200">
                                        <!-- Ícono -->
                                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 4.5h14.25M3 9h9.75M3 13.5h9.75m4.5-4.5v12m0 0-3.75-3.75M17.25 21 21 17.25" />
                                        </svg>
                                        Slug
                                    </span>
                            </p>
                        </th>
                        <th class="p-4 border-b border-slate-600 bg-slate-700 cursor-pointer" onclick="">
                            <p class="text-sm font-normal leading-none text-slate-300">
                                    <span class="inline-flex items-center text-sm text-gray-700 dark:text-gray-200">
                                        <!-- Ícono -->
                                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 4.5h14.25M3 9h9.75M3 13.5h9.75m4.5-4.5v12m0 0-3.75-3.75M17.25 21 21 17.25" />
                                        </svg>
                                        Options
                                    </span>
                            </p>
                        </th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($categories as $category)
                        <tr class="hover:bg-slate-700" x-data="{ confirmUpdate: false, name: '{{ $category->name }}', slug: '{{ $category->slug }}' }"  x-show="name.toLowerCase().includes(search.toLowerCase()) || slug.toLowerCase().includes(search.toLowerCase())">

                                <td class="p-4 border-b border-slate-700">
                                    <input type="checkbox" class="w-4 h-4 text-blue-600 bg-gray-100 border-gray-300 rounded-sm focus:ring-blue-500 dark:focus:ring-blue-600 dark:ring-offset-gray-800 dark:focus:ring-offset-gray-800 focus:ring-2 dark:bg-gray-700 dark:border-gray-600" :checked="isChecked({{ $category->id }})" @change="toggleOne({{ $category->id }})">
                                </td>

                                <td class="p-4 border-b border-slate-700">
                                    <input type="text" x-model="name" name="name" value="{{ old('name', $category->name) }}"
                                        class="w-full border px-2 py-1 rounded dark:bg-gray-800 dark:text-white">
                                        <!-- Mensaje de validación frontend -->
                                            <template x-if="name.trim() === ''">
                                                <p class="text-red-500 text-xs mt-1">Name is required</p>
                                            </template>
                                </td>

                                <td class="p-4 border-b border-slate-700">
                                    <input type="text" x-model="slug" name="slug" value="{{ old('slug', $category->slug) }}"
                                        class="w-full border px-2 py-1 rounded dark:bg-gray-800 dark:text-white">
                                        <template x-if="slug.trim() === ''">
                                                <p class="text-red-500 text-xs mt-1">Slug is required</p>
                                         </template>
                                </td>

                                <td class="p-4 border-b border-slate-700">
                                    <div class="flex gap-2">
                                        {{-- Update button with respective confirmaation dialog --}}
                                        <div>
                                            <button @click="confirmUpdate = true" class="px-2 py-1 bg-yellow-600 hover:bg-yellow-700 text-white rounded-md text-xs" :disabled="name.trim() === '' || slug.trim() === ''" ...>
                                                <span class="inline-flex items-center text-sm text-gray-700 dark:text-gray-200">
                                                    <!-- Ícono -->
                                                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6">
                                                            <path stroke-linecap="round" stroke-linejoin="round" d="M16.023 9.348h4.992v-.001M2.985 19.644v-4.992m0 0h4.992m-4.993 0 3.181 3.183a8.25 8.25 0 0 0 13.803-3.7M4.031 9.865a8.25 8.25 0 0 1 13.803-3.7l3.181 3.182m0-4.991v4.99" />
                                                        </svg>
                                                        Update
                                                </span>
                                            </button>

                                            <div x-show="confirmUpdate" class="fixed inset-0 z-50 flex items-center justify-center bg-black bg-opacity-50" style="display: none;">
                                                <div class="bg-white dark:bg-gray-800 rounded-lg shadow-lg p-6 w-full max-w-md">
                                                    <h2 class="text-lg font-semibold text-gray-800 dark:text-gray-100 mb-4">
                                                        Are you sure you want to update this record?
                                                    </h2>
                                                    <p class="text-sm text-gray-600 dark:text-gray-300 mb-6">This cannot be undone.</p>
                                                    <div class="flex justify-end space-x-2">
                                                        <button @click="confirmUpdate = false" class="px-4 py-2 bg-gray-300 dark:bg-gray-600 text-gray-800 dark:text-white rounded hover:bg-gray-400">
                                                            Cancel
                                                        </button>
                                                        <form action="{{ route('admin.categories.update', $category) }}" method="POST">
                                                            @csrf
                                                            @method('PUT')
                                                            {{-- Por esto no funcionaba: --}}
                                                             <!-- Campos ocultos con los valores de los inputs -->
                                                            <input type="hidden" name="name" :value="name">
                                                            <input type="hidden" name="slug" :value="slug">
                                                            <button type="submit" class="px-2 py-1 bg-green-600 hover:bg-green-700 text-white rounded-md text-xs">
                                                                <span class="inline-flex items-center text-sm text-gray-700 dark:text-gray-200">
                                                                    <!-- Ícono -->
                                                                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6">
                                                                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                                                                        </svg>
                                                                        Yes, Update!
                                                                </span>
                                                            </button>
                                                        </form>
                                                    </div>
                                                </div>

                                            </div>
                                        </div>
                                        {{-- Delete button with respective confirmation dialog --}}
                                        <div x-data ="{confirmDelete: false}">
                                            <button @click="confirmDelete = true" class="px-2 py-1 bg-red-600 hover:bg-red-700 text-white rounded-md text-xs">
                                                <span class="inline-flex items-center text-sm text-gray-700 dark:text-gray-200">
                                                    <!-- Ícono -->
                                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6">
                                                        <path stroke-linecap="round" stroke-linejoin="round" d="m14.74 9-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 0 1-2.244 2.077H8.084a2.25 2.25 0 0 1-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 0 0-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 0 1 3.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 0 0-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 0 0-7.5 0" />
                                                    </svg>
                                                        Delete
                                                </span>
                                            </button>

                                            <div x-show="confirmDelete" class="fixed inset-0 z-50 flex items-center justify-center bg-black bg-opacity-50" style="display: none;">
                                                <div class="bg-white dark:bg-gray-800 rounded-lg shadow-lg p-6 w-full max-w-md">
                                                    <h2 class="text-lg font-semibold text-gray-800 dark:text-gray-100 mb-4">
                                                        Are you sure you want to delete this record?
                                                    </h2>
                                                    <p class="text-sm text-gray-600 dark:text-gray-300 mb-6">This cannot be undone.</p>
                                                    <div class="flex justify-end space-x-2">
                                                        <button @click="confirmDelete = false" class="px-4 py-2 bg-gray-300 dark:bg-gray-600 text-gray-800 dark:text-white rounded hover:bg-gray-400">
                                                            Cancel
                                                        </button>
                                                        <form action="{{ route('admin.categories.destroy', $category) }}" method="POST">
                                                            @csrf
                                                            @method('DELETE')
                                                            <button type="submit" class="px-2 py-1 bg-red-600 hover:bg-red-700 text-white rounded-md text-xs">
                                                                <span class="inline-flex items-center text-sm text-gray-700 dark:text-gray-200">
                                                                    <!-- Ícono -->
                                                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6">
                                                                        <path stroke-linecap="round" stroke-linejoin="round" d="m14.74 9-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 0 1-2.244 2.077H8.084a2.25 2.25 0 0 1-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 0 0-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 0 1 3.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 0 0-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 0 0-7.5 0" />
                                                                    </svg>
                                                                        Yes, delete!
                                                                </span>
                                                            </button>
                                                        </form>
                                                    </div>
                                                </div>

                                            </div>
                                        </div>
                                    </div>
                                </td>


                        </tr>
                    @empty
                        <tr class="hover:bg-slate-700">
                            <td class="p-4 border-b border-slate-700">
                                <p class="text-sm text-slate-100 font-semibold">
                                    No Categories yet!
                                </p>
                            </td>
                            <td class="p-4 border-b border-slate-700">
                                <p class="text-sm text-slate-100 font-semibold">
                                    No slug yet!
                                </p>
                            </td>
                            <td class="p-4 border-b border-slate-700">
                                <p class="text-sm text-slate-100 font-semibold">
                                    No options yet!
                                </p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
            <!-- Debug: Muestra los seleccionados -->
            <div class="mt-4 text-white">
                Seleccionados: <span x-text="selected.join(', ')"></span>
            </div>
            </div>

            <!-- Enlaces de paginación -->
            <div class="mt-6">
                {{ $categories->links() }}
            </div>




        </x-panel>
    </x-section>
        </div>
</x-app-layout>
