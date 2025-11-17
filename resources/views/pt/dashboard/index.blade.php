<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Dashboard Personal Trainer') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <div class="md:col-span-2">

                            @include('karyawan.presensi._box', ['presensiAktif' => $presensiAktif])

            

                    <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                        <div class="p-6 text-gray-900 dark:text-gray-100">


                            <h3 class="text-lg font-medium mb-4">Jadwal Klien (Akan Datang)</h3>

                            <div
                                class="border-dashed border-2 border-gray-300 dark:border-gray-600 rounded-lg h-64 flex items-center justify-center mb-6">
                                <span class="text-gray-400">Placeholder Kalender</span>
                            </div>

                            <h4 class="text-md font-medium mb-2">Sesi Berikutnya:</h4>
                            <div class="space-y-4">
                                @forelse ($jadwal as $sesi)
                                    <div
                                        class="p-4 bg-gray-50 dark:bg-gray-700 rounded-lg flex justify-between items-center">
                                        <div>
                                            <div class="font-semibold text-indigo-600 dark:text-indigo-400">
                                                {{ $sesi->pelanggan->user->username ?? 'Klien' }}
                                            </div>
                                            <div class="text-sm text-gray-600 dark:text-gray-300">
                                                {{ \Carbon\Carbon::parse($sesi->waktu)->isoFormat('dddd, DD MMMM YYYY - HH:mm') }}
                                            </div>
                                        </div>
                                        <span
                                            class="text-sm font-medium text-gray-700 dark:text-gray-200">{{ $sesi->status }}</span>
                                    </div>
                                @empty
                                    <p class="text-gray-500">Tidak ada jadwal akan datang.</p>
                                @endforelse
                            </div>
                        </div>
                    </div>
                </div>

                <div class="md:col-span-1 space-y-6">
                    <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                        <div class="p-6">
                            <h3 class="text-lg font-medium mb-4 text-gray-900 dark:text-gray-100">Daftar Klien Anda</h3>
                            <ul class="space-y-3">
                                @forelse ($klien as $k)
                                    <li class="flex items-center space-x-3">
                                        <div
                                            class="h-8 w-8 rounded-full bg-indigo-500 text-white flex items-center justify-center text-xs font-bold">
                                            {{ substr($k->user->username, 0, 1) }}
                                        </div>
                                        <span class="text-gray-700 dark:text-gray-300">{{ $k->user->username }}</span>
                                    </li>
                                @empty
                                    <li class="text-gray-500 text-sm">Belum ada klien.</li>
                                @endforelse
                            </ul>
                        </div>
                    </div>

                    <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                        <div class="p-6">
                            <h3 class="text-lg font-medium mb-4 text-gray-900 dark:text-gray-100">Pesan Terbaru</h3>
                            <div class="space-y-4">
                                <p class="text-gray-500 text-sm">Fitur chat akan dibuat di sini.</p>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>
</x-app-layout>