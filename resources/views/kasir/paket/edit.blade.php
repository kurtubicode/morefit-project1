<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Edit Paket: ') }} {{ $paket->nama_paket }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    
                    @if ($errors->any())
                        <div class="mb-4 bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative" role="alert">
                            <strong class="font-bold">Oops!</strong>
                            <span class="block sm:inline">Ada beberapa masalah dengan input Anda.</span>
                            <ul class="mt-3 list-disc list-inside">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form action="{{ route('kasir.paket.update', $paket->id_paket) }}" method="POST">
                        @csrf @method('PUT') <div class="mb-4">
                            <label for="nama_paket" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Nama Paket</label>
                            <input type="text" name="nama_paket" id="nama_paket" value="{{ old('nama_paket', $paket->nama_paket) }}"
                                   class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 dark:bg-gray-700 dark:border-gray-600 dark:text-white" required>
                        </div>

                        <div class="mb-4">
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Termasuk Personal Trainer (PT)?</label>
                            <div class="mt-1 flex space-x-4">
                                <label class="flex items-center">
                                    <input type="radio" name="using_pt" value="1" class="focus:ring-indigo-500 h-4 w-4 text-indigo-600 border-gray-300 dark:bg-gray-700 dark:border-gray-600" 
                                        {{ old('using_pt', $paket->using_pt) == 1 ? 'checked' : '' }}>
                                    <span class="ml-2 text-gray-700 dark:text-gray-300">Ya, Termasuk PT</span>
                                </label>
                                <label class="flex items-center">
                                    <input type="radio" name="using_pt" value="0" class="focus:ring-indigo-500 h-4 w-4 text-indigo-600 border-gray-300 dark:bg-gray-700 dark:border-gray-600"
                                        {{ old('using_pt', $paket->using_pt) == 0 ? 'checked' : '' }}>
                                    <span class="ml-2 text-gray-700 dark:text-gray-300">Tidak (Hanya Akses Gym/Kelas)</span>
                                </label>
                            </div>
                        </div>

                        <div class="mb-4">
                            <label for="jenis" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Jenis Paket</tabel>
                            <select name="jenis" id="jenis"
                                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 dark:bg-gray-700 dark:border-gray-600 dark:text-white" required>
                                <option value="gym" {{ old('jenis', $paket->jenis) == 'gym' ? 'selected' : '' }}>Gym</option>
                                <option value="kelas" {{ old('jenis', $paket->jenis) == 'kelas' ? 'selected' : '' }}>Kelas (Sewa Ruangan)</option>
                            </select>
                        </div>

                        <div class="mb-4">
                            <label for="durasi" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Durasi (dalam hari)</label>
                            <input type="number" name="durasi" id="durasi" value="{{ old('durasi', $paket->durasi) }}"
                                   class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 dark:bg-gray-700 dark:border-gray-600 dark:text-white" required>
                        </div>
                        
                        <div class="mb-4">
                            <label for="harga" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Harga (Rp)</label>
                            <input type="number" name="harga" id="harga" value="{{ old('harga', $paket->harga) }}"
                                   class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 dark:bg-gray-700 dark:border-gray-600 dark:text-white" required>
                        </div>

                        <div class="flex items-center justify-end mt-4">
                            <a href="{{ route('kasir.paket.index') }}" class="text-gray-600 dark:text-gray-400 hover:text-gray-900 mr-4">
                                Batal
                            </a>
                            <button type="submit" class="px-4 py-2 bg-indigo-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-indigo-500 active:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition ease-in-out duration-150">
                                Update Paket
                            </button>
                        </div>
                    </form>

                </div>
            </div>
        </div>
    </div>
</x-app-layout>