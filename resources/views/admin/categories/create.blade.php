<x-app-layout>
    <x-slot name="header">
                <div class="w-full flex flex-row items-center justify-between">
            <h2 class="text-x1 font-semibold leading-tight text-gray-800 dark:text-gray-200">
                Create Category
            </h2>
        </div>
    </x-slot>
    <x-section>
        <x-panel>
            <div class="max-w-xl">
                <header>
                    <h2 class="text-lg font-medium text-gray-900 dark:text-gray-100">
                        Add new category
                    </h2>
                    <p class="mt-1 text-sm text-gray-600 dark:text-gray-400">
                        Type details for the new category
                    </p>
                </header>
                <section>
                    <x-category-form :action="route('admin.categories.store')"/>
                </section>

            </div>
        </x-panel>
    </x-section>
</x-app-layout>
