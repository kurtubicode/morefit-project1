<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Riwayat Progres Latihan Anda') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    
                    <h3 class="text-lg font-medium mb-4">Catatan dari Personal Trainer Anda</h3>
                    <div class="space-y-6">
                        
                        @forelse ($riwayat as $catatan)
                            <div class="border-b border-gray-200 dark:border-gray-700 pb-4">
                                <div class="flex justify-between items-center mb-2">
                                    <span class="font-semibold text-indigo-600 dark:text-indigo-400">
                                        {{ $catatan->pt->user->username ?? 'PT' }}
                                    </span>
                                    <span class="text-sm text-gray-500 dark:text-gray-400">
                                        {{ $catatan->tgl_latihan->isoFormat('dddd, DD MMMM YYYY - HH:mm') }}
                                    </span>
                                </div>
                                
                                <p class="mt-1 text-gray-700 dark:text-gray-300 whitespace-pre-line">
                                    {{ $catatan->catatan_pt }}
                                </p>
                            </div>
                        @empty
                            <p class="text-gray-500 dark:text-gray-400">
                                Belum ada catatan progres latihan dari PT Anda.
                            </p>
                        @endforelse

                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>