<ul>
    <li class="mb-2">
        <a href="#"
            class="block p-2 rounded hover:bg-gray-700 {{ request()->routeIs('manajer.karyawan*') ? 'bg-gray-900' : '' }}">
            Dashboard
        </a>
    </li>
    <li class="mb-2">
        <a href="{{ route('manajer.karyawan.index') }}"
            class="block p-2 rounded hover:bg-gray-700 {{ request()->routeIs('manajer.karyawan*') ? 'bg-gray-900' : '' }}">
            Kelola Karyawan
        </a>
    </li>
    <li class="mb-2">
        <a href="{{ route('manajer.laporan.transaksi') }}"
            class="block p-2 rounded hover:bg-gray-700 {{ request()->routeIs('manajer.laporan.transaksi') ? 'bg-gray-900' : '' }}">
            Laporan Transaksi
        </a>
    </li>
    <li class="mb-2">
        <a href="{{ route('manajer.laporan.presensi') }}"
            class="block p-2 rounded hover:bg-gray-700 {{ request()->routeIs('manajer.laporan.presensi') ? 'bg-gray-900' : '' }}">
            Laporan Presensi
        </a>
    </li>
    <li class="mb-2">
        <a href="{{ route('manajer.laporan.pelanggan') }}"
            class="block p-2 rounded hover:bg-gray-700 {{ request()->routeIs('manajer.laporan.pelanggan') ? 'bg-gray-900' : '' }}">
            Laporan Pelanggan
        </a>
    </li>
    <li class="mb-2">
        <a href="{{ route('manajer.laporan.kinerja_pt') }}"
            class="block p-2 rounded hover:bg-gray-700 {{ request()->routeIs('manajer.laporan.kinerja_pt') ? 'bg-gray-900' : '' }}">
            Laporan Kinerja PT
        </a>
    </li>
    <li class="mb-2">
        <a href="#"
            class="block p-2 rounded hover:bg-gray-700 {{ request()->routeIs('manajer.karyawan*') ? 'bg-gray-900' : '' }}">
            Ulasan Pelanggan
        </a>
    </li>
</ul>