            @props([
                'action',
                'method' => 'POST',
                'category' =>null
            ])
            <form action="{{ $action }}" method="post" class="mt-6 space-y-6">
                @csrf
                @if ($method !== 'POST')
                    @method($method)
                @endif
                <label for="name" class="block font-medium text-sm text-gray-700 dark:text-gray-300">Name</label>
                <input type="text" name="name" id="name" class="mt-1 block w-full rounded-md border-gray-300 dark:bg-gray-700 dark:text-white shadow-sm focus:ring-blue-500 focus:border-blue-500 sm:text-sm" required autofocus>
                <div class="flex items-center gap-4">
                    <x-primary-button>{{ __('Save') }}</x-primary-button>

                    <button type="button" @click="showCreate = false"
                                class="px-4 py-2 bg-gray-300 dark:bg-gray-600 text-gray-800 dark:text-white rounded hover:bg-gray-400">
                                Cancel
                            </button>
                </div>
            </form>
