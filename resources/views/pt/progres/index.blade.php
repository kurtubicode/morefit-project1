<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Progres Latihan: ') }} {{ $pelanggan->user->username }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            @if (session('success'))
                <div class="mb-4 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative"
                    role="alert">
                    {{ session('success') }}
                </div>
            @endif
            @if ($errors->any())
                <div class="mb-4 bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative" role="alert">
                    <strong class="font-bold">Error!</strong> {{ $errors->first() }}
                </div>
            @endif

            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg mb-6">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    <h3 class="text-lg font-medium mb-4">Tambah Catatan Sesi Latihan</h3>
                    <form action="{{ route('pt.progres.store', $pelanggan->id_pelanggan) }}" method="POST">
                        @csrf

                        <div class="mb-4">
                            <label for="catatan_pt"
                                class="block text-sm font-medium text-gray-700 dark:text-gray-300">Catatan Latihan Hari
                                Ini</label>
                            <textarea name="catatan_pt" id="catatan_pt" rows="4"
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 dark:bg-gray-700 dark:border-gray-600 dark:text-white"
                                placeholder="Contoh: Latihan Dada. Bench press 50kg (3 set x 8 reps). Dumbbell flys 20kg..."
                                required>{{ old('catatan_pt') }}</textarea>
                        </div>

                        <div class="mb-4">
                            <label for="tgl_latihan"
                                class="block text-sm font-medium text-gray-700 dark:text-gray-300">Tanggal
                                Latihan</label>
                            <input type="datetime-local" name="tgl_latihan" id="tgl_latihan"
                                value="{{ old('tgl_latihan', now()->format('Y-m-d\TH:i')) }}"
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 dark:bg-gray-700 dark:border-gray-600 dark:text-white"
                                required>
                        </div>

                        <button type="submit"
                            class="px-4 py-2 bg-indigo-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-indigo-500">
                            Simpan Catatan
                        </button>
                    </form>
                </div>
            </div>

            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    <h3 class="text-lg font-medium mb-4">Riwayat Progres Latihan</h3>
                    <div class="space-y-4">

                        @forelse ($riwayat as $catatan)
                            <div class="border-b border-gray-200 dark:border-gray-700 pb-4">
                                <p class="text-sm text-gray-500 dark:text-gray-400">
                                    {{ $catatan->tgl_latihan->isoFormat('dddd, DD MMMM YYYY - HH:mm') }}
                                </p>
                                <p class="mt-1 text-gray-700 dark:text-gray-300 whitespace-pre-line">
                                    {{ $catatan->catatan_pt }}
                                </p>
                            </div>
                        @empty
                            <p class="text-gray-500">Belum ada riwayat progres untuk klien ini.</p>
                        @endforelse

                    </div>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>