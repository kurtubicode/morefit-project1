<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Transaksi / Point of Sale (POS)') }}
        </h2>
    </x-slot>

    <div class="py-12" x-data="{ 
            tab: 'paket',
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
                <div class="mb-4 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative"
                    role="alert">
                    {{ session('success') }}
                </div>
            @endif
            @if ($errors->any())
                <div class="mb-4 bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative" role="alert">
                    <strong class="font-bold">Error!</strong>
                    <ul class="mt-2 list-disc list-inside">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="mb-4 border-b border-gray-200 dark:border-gray-700">
                <nav class="-mb-px flex space-x-8" aria-label="Tabs">
                    <button @click="tab = 'paket'"
                        :class="{ 'border-indigo-500 text-indigo-600': tab === 'paket', 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300': tab !== 'paket' }"
                        class="whitespace-nowrap py-4 px-1 border-b-2 font-medium text-sm">
                        Jual Paket Membership
                    </button>
                    <button @click="tab = 'sewa'"
                        :class="{ 'border-indigo-500 text-indigo-600': tab === 'sewa', 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300': tab !== 'sewa' }"
                        class="whitespace-nowrap py-4 px-1 border-b-2 font-medium text-sm">
                        Konfirmasi Booking Ruangan
                    </button>
                </nav>
            </div>

            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">

                <div x-show="tab === 'paket'" class="p-6 text-gray-900 dark:text-gray-100">
                    <form action="{{ route('kasir.transaksi.store') }}" method="POST">
                        @csrf
                        <div class="flex flex-col md:flex-row gap-8">

                            <div class="w-full md:w-2/3">
                                <h3 class="text-lg font-medium mb-4 dark:text-gray-200">Pilih Paket Membership</h3>
                                <div class="grid grid-cols-2 lg:grid-cols-3 gap-4">
                                    @foreach ($pakets as $paket)
                                        <label @click="pilihPaket({{ $paket->id_paket }})"
                                            :class="{ 'ring-2 ring-indigo-500 border-indigo-500': selectedPaketId == {{ $paket->id_paket }} }"
                                            class="block p-4 border dark:border-gray-700 rounded-lg cursor-pointer hover:border-indigo-500">
                                            <input type="radio" name="id_paket" value="{{ $paket->id_paket }}"
                                                class="sr-only">
                                            <div class="font-semibold dark:text-white">{{ $paket->nama_paket }}</div>
                                            <div class="text-sm text-gray-600 dark:text-gray-400">{{ $paket->durasi }} hari
                                            </div>
                                            <div class="text-lg font-bold mt-2 dark:text-white">
                                                Rp {{ number_format($paket->harga, 0, ',', '.') }}
                                            </div>
                                        </label>
                                    @endforeach
                                </div>
                                <hr class="my-6 border-gray-300 dark:border-gray-700">
                                <h3 class="text-lg font-medium mb-4 dark:text-gray-200">Pilih Pelanggan</h3>
                                <select name="id_user"
                                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 dark:bg-gray-700 dark:border-gray-600 dark:text-white"
                                    required>
                                    <option value="">Pilih Pelanggan...</option>
                                    @foreach ($pelanggans as $pelanggan)
                                        <option value="{{ $pelanggan->id_user }}">{{ $pelanggan->username }}
                                            ({{ $pelanggan->email }})</option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="w-full md:w-1/3">
                                <div class="bg-gray-50 dark:bg-gray-700 p-6 rounded-lg shadow-inner">
                                    <h3 class="text-lg font-medium mb-4 dark:text-gray-200">Ringkasan & Pembayaran</h3>
                                    <div x-show="!selectedPaket" class="text-gray-500 text-sm">Pilih pelanggan dan
                                        paket.</div>
                                    <div x-show="selectedPaket" style="display: none;">
                                        <div class="flex justify-between mb-2">
                                            <span class="text-gray-600 dark:text-gray-400"
                                                x-text="selectedPaket.nama_paket"></span>
                                            <span class="font-semibold dark:text-white"
                                                x-text="'Rp ' + new Intl.NumberFormat('id-ID').format(selectedPaket.harga)"></span>
                                        </div>
                                        <hr class="my-3 border-gray-300 dark:border-gray-600">
                                        <div class="flex justify-between font-bold text-lg">
                                            <span class="dark:text-white">TOTAL</span>
                                            <span class="dark:text-white"
                                                x-text="'Rp ' + new Intl.NumberFormat('id-ID').format(total)"></span>
                                        </div>
                                    </div>
                                    <div class="mt-6">
                                        <label for="metode_pembayaran"
                                            class="block text-sm font-medium text-gray-700 dark:text-gray-300">Metode
                                            Pembayaran</label>
                                        <select name="metode_pembayaran" id="metode_pembayaran"
                                            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 dark:bg-gray-700 dark:border-gray-600 dark:text-white"
                                            required>
                                            <option value="tunai">Tunai</option>
                                            <option value="qris">QRIS</option>
                                            <option value="transfer">Transfer Bank</option>
                                        </select>
                                    </div>
                                    <div class="mt-6">
                                        <button type="submit"
                                            class="w-full px-4 py-3 bg-indigo-600 border rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-indigo-500"
                                            :disabled="!selectedPaket"
                                            :class="{ 'opacity-50 cursor-not-allowed': !selectedPaket }">
                                            Konfirmasi Pembayaran
                                        </button>
                                    </div>
                                </div>
                            </div>

                        </div>
                    </form>
                </div>

                <div x-show="tab === 'sewa'" class="p-6 text-gray-900 dark:text-gray-100" style="display: none;">
                    <h3 class="text-lg font-medium mb-4">Konfirmasi Pembayaran Sewa Ruangan</h3>

                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
                            <thead class="bg-gray-50 dark:bg-gray-700">
                                <tr>
                                    <th
                                        class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">
                                        Pelanggan</th>
                                    <th
                                        class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">
                                        Tanggal</th>
                                    <th
                                        class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">
                                        Waktu</th>
                                    <th
                                        class="px-6 py-3 text-right text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">
                                        Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white dark:bg-gray-800 divide-y divide-gray-200 dark:divide-gray-700">
                                @forelse ($bookingsRuangan as $booking)
                                    <tr>
                                        <td
                                            class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900 dark:text-white">
                                            {{ $booking->pelanggan->user->username ?? 'Error' }}
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 dark:text-gray-400">
                                            {{ \Carbon\Carbon::parse($booking->tgl_sewa)->isoFormat('DD MMM YYYY') }}
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 dark:text-gray-400">
                                            {{ \Carbon\Carbon::parse($booking->waktu_mulai)->format('H:i') }} -
                                            {{ \Carbon\Carbon::parse($booking->waktu_selesai)->format('H:i') }}
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                            <form
                                                action="{{ route('kasir.transaksi.sewa.konfirmasi', $booking->id_jadwal_ruangan) }}"
                                                method="POST">
                                                @csrf
                                                <button typeG="submit"
                                                    class="text-green-600 hover:text-green-900 font-semibold">
                                                    Konfirmasi Bayar
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4"
                                            class="px-6 py-4 whitespace-nowrap text-center text-sm text-gray-500">
                                            Tidak ada booking ruangan yang perlu dikonfirmasi.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

            </div>
        </div>
    </div>
</x-app-layout>