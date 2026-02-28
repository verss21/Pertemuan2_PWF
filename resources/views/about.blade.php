<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('About Me') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    <h3 class="text-lg font-bold mb-4">Biodata Diri</h3>
                    <div class="space-y-4">
                        <div>
                            <span class="font-semibold w-32 inline-block">Raehan Arjun</span>
                        </div>
                        <div>
                            <span class="font-semibold w-32 inline-block">20230140120</span> 
                        </div>
                        <div>
                            <span class="font-semibold w-32 inline-block">Teknologi Informasi</span>
                        </div>
                        <div>
                            <span class="font-semibold w-32 inline-block">Main Game</span>
                        </div>
                    </div>
                    
                    <div class="mt-8 pt-4 border-t border-gray-200 dark:border-gray-700 text-sm text-gray-500 dark:text-gray-400">
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
