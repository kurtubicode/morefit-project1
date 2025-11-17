<ul>
    <li class="mb-2">
        <a href="{{ route('dashboard') }}"
            class="block p-2 rounded hover:bg-gray-700 {{ request()->routeIs('dashboard') ? 'bg-gray-900' : '' }}">
            Dashboard PT
        </a>
    </li>
    <li class="mb-2">
        <a href="#" class="block p-2 rounded hover:bg-gray-700">
            Jadwal Latihan
        </a>
    </li>
    <li class="mb-2">
        <a href="{{ route('pt.klien.index') }}"
            class="block p-2 rounded hover:bg-gray-700 {{ request()->routeIs('pt.klien.index') ? 'bg-gray-900' : '' }}">
            Daftar Pelanggan
        </a>
    <li class="mb-2">
        <a href="{{ route('pt.jadwal.index') }}"
            class="block p-2 rounded hover:bg-gray-700 {{ request()->routeIs('pt.jadwal.*') ? 'bg-gray-900' : '' }}">
            Kelola Jadwal
        </a>
    </li>
    <li class="mb-2">
        <a href="#" class="block p-2 rounded hover:bg-gray-700">
            Presensi Pelatihan
        </a>
    </li>
    <li class="mb-2">
        <a href="#" class="block p-2 rounded hover:bg-gray-700">
            Riwayat Pelatihan
        </a>
    </li>
    <li class="mb-2">
        <a href="{{ route('chat.index') }}"
            class="block p-2 rounded hover:bg-gray-700 {{ request()->routeIs('chat.*') ? 'bg-gray-900' : '' }}">
            Pesan Terbaru
        </a>
    </li>
</ul>