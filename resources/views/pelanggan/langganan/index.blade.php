<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Beli atau Perpanjang Langganan') }}
        </h2>
    </x-slot>

    <div class="py-12" 
         x-data="{ 
            pakets: {{ $pakets->keyBy('id_paket') }}, 
            selectedPaketId: null,
            selectedPaket: null,
            total: 0,
            
            pilihPaket(id) {
                this.selectedPaketId = id;
                this.selectedPaket = this.pakets[id];
                this.total = this.selectedPaket.harga;
            }
         }">
        
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
            @if (session('success'))
                <div class="mb-4 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative" role="alert">
                    {{ session('success') }}
                </div>
            @endif
            @if ($errors->any())
                <div class="mb-4 bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative" role="alert">
                    <strong class="font-bold">Error!</strong> {{ $errors->first() }}
                </div>
            @endif

            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <form action="{{ route('pelanggan.langganan.store') }}" method="POST">
                    @csrf
                    <div class="p-6 text-gray-900 dark:text-gray-100">
                        <div class="flex flex-col md:flex-row gap-8">
                            
                            <div class="w-full md:w-2/3">
                                <h3 class="text-lg font-medium mb-4 dark:text-gray-200">Pilih Paket Membership</h3>
                                <div class="grid grid-cols-2 lg:grid-cols-3 gap-4">
                                    @foreach ($pakets as $paket)
                                        <label @click="pilihPaket({{ $paket->id_paket }})"
                                            :class="{ 'ring-2 ring-indigo-500 border-indigo-500': selectedPaketId == {{ $paket->id_paket }} }"
                                            class="block p-4 border dark:border-gray-700 rounded-lg cursor-pointer hover:border-indigo-500">
                                            
                                            <input type="radio" name="id_paket" value="{{ $paket->id_paket }}" class="sr-only">
                                            
                                            <div class="font-semibold dark:text-white">{{ $paket->nama_paket }}</div>
                                            <div class="text-sm text-gray-600 dark:text-gray-400">{{ $paket->durasi }} hari</div>
                                            <div class="text-lg font-bold mt-2 dark:text-white">
                                                Rp {{ number_format($paket->harga, 0, ',', '.') }}
                                            </div>
                                        </label>
                                    @endforeach
                                </div>
                            </div>

                            <div class="w-full md:w-1/3">
                                <div class="bg-gray-50 dark:bg-gray-700 p-6 rounded-lg shadow-inner">
                                    <h3 class="text-lg font-medium mb-4 dark:text-gray-200">Ringkasan Pembelian</h3>
                                    
                                    <div x-show="!selectedPaket" class="text-gray-500 text-sm">
                                        Pilih paket untuk melanjutkan.
                                    </div>

                                    <div x-show="selectedPaket" style="display: none;">
                                        <div class="flex justify-between mb-2">
                                            <span class="text-gray-600 dark:text-gray-400" x-text="selectedPaket.nama_paket"></span>
                                            <span class="font-semibold dark:text-white" x-text="'Rp ' + new Intl.NumberFormat('id-ID').format(selectedPaket.harga)"></span>
                                        </div>
                                        <hr class="my-3 border-gray-300 dark:border-gray-600">
                                        <div class="flex justify-between font-bold text-lg">
                                            <span class="dark:text-white">TOTAL</span>
                                            <span class="dark:text-white" x-text="'Rp ' + new Intl.NumberFormat('id-ID').format(total)"></span>
                                        </div>
                                    </div>
                                    
                                    <div class="mt-6">
                                        <label for="metode_pembayaran" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Metode Pembayaran</label>
                                        <select name="metode_pembayaran" id="metode_pembayaran"
                                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 dark:bg-gray-700 dark:border-gray-600 dark:text-white" required>
                                            <option value="">Pilih Metode...</option>
                                            <option value="qris">QRIS (Konfirmasi di Kasir)</option>
                                            <option value="transfer">Transfer Bank (Konfirmasi di Kasir)</option>
                                            <option value="tunai">Bayar di Kasir</option>
                                        </select>
                                    </div>

                                    <div class="mt-6">
                                        <button type="submit" 
                                                class="w-full px-4 py-3 bg-indigo-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-indigo-500 active:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition ease-in-out duration-150"
                                                :disabled="!selectedPaket"
                                                :class="{ 'opacity-50 cursor-not-allowed': !selectedPaket }">
                                            Beli Paket
                                        </button>
                                    </div>
                                    <p class="text-xs text-gray-500 dark:text-gray-400 mt-4 text-center">
                                        *Semua pembayaran akan diverifikasi oleh Kasir.
                                    </p>
                                </div>
                            </div>

                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>