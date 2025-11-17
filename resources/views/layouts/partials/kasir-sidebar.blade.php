<ul>
    <li class="mb-2">
        <a href="#"
            class="block p-2 rounded hover:bg-gray-700 {{ request()->routeIs('kasir.transaksi') ? 'bg-gray-900' : '' }}">
            Dashbroad
        </a>
    </li>
    <li class="mb-2">
        <a href="{{ route('kasir.transaksi.index') }}"
            class="block p-2 rounded hover:bg-gray-700 {{ request()->routeIs('kasir.transaksi*') ? 'bg-gray-900' : '' }}">
            Transaksi
        </a>
    </li>
    <li class="mb-2">
        <a href="#"
            class="block p-2 rounded hover:bg-gray-700 {{ request()->routeIs('kasir.transaksi') ? 'bg-gray-900' : '' }}">
            Validasi Pembayaran
        </a>
    </li>
    <li class="mb-2">
        <a href="{{ route('kasir.pelanggan.index') }}"
            class="block p-2 rounded hover:bg-gray-700 {{ request()->routeIs('kasir.pelanggan*') ? 'bg-gray-900' : '' }}">
            Daftar Pelanggan
        </a>
    </li>
    <li class="mb-2">
        <a href="{{ route('kasir.pt.index') }}"
            class="block p-2 rounded hover:bg-gray-700 {{ request()->routeIs('kasir.pt*') ? 'bg-gray-900' : '' }}">
            Daftar PT
        </a>
    </li>
    <li class="mb-2">
        <a href="{{ route('kasir.paket.index') }}"
            class="block p-2 rounded hover:bg-gray-700 {{ request()->routeIs('kasir.paket*') ? 'bg-gray-900' : '' }}">
            Data Paket
        </a>
    </li>
    <li class="mb-2">
        <a href="{{ route('kasir.riwayat.index') }}"
            class="block p-2 rounded hover:bg-gray-700 {{ request()->routeIs('kasir.riwayat*') ? 'bg-gray-900' : '' }}">
            Riwayat Transaksi
        </a>
    </li>
    <li class="mb-2">
        <a href="#"
            class="block p-2 rounded hover:bg-gray-700 {{ request()->routeIs('kasir.presensi*') ? 'bg-gray-900' : '' }}">
            Presensi
        </a>
    </li>
</ul>