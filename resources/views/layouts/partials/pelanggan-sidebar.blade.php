<ul>
    <li class="mb-2">
        <a href="#" class="block p-2 rounded hover:bg-gray-700">
            Dashboard
        </a>
    </li>
    <li class="mb-2">
        <a href="#" class="block p-2 rounded hover:bg-gray-700">
            Profil
        </a>
    </li>
    <li class="mb-2">
        <a href="{{ route('pelanggan.booking.index') }}"
            class="block p-2 rounded hover:bg-gray-700 {{ request()->routeIs('pelanggan.booking.index') ? 'bg-gray-900' : '' }}">
            Booking Sesi
        </a>
    </li>
    <li class="mb-2">
        <a href="{{ route('pelanggan.sewa.index') }}"
            class="block p-2 rounded hover:bg-gray-700 {{ request()->routeIs('pelanggan.sewa.index') ? 'bg-gray-900' : '' }}">
            Sewa Ruangan/Kelas
        </a>
    </li>
    <li class="mb-2">
        <a href="{{ route('pelanggan.kunjungan.index') }}"
            class="block p-2 rounded hover:bg-gray-700 {{ request()->routeIs('pelanggan.kunjungan.index') ? 'bg-gray-900' : '' }}">
            Presensi Kunjungan (Scan)
        </a>
    </li>
    <li class="mb-2">
        <a href="{{ route('pelanggan.progres.index') }}"
            class="block p-2 rounded hover:bg-gray-700 {{ request()->routeIs('pelanggan.progres.index') ? 'bg-gray-900' : '' }}">
            Riwayat Progres Saya
        </a>
    </li>
    <li class="mb-2">
        <a href="{{ route('pelanggan.langganan.index') }}"
            class="block p-2 rounded hover:bg-gray-700 {{ request()->routeIs('pelanggan.langganan.index') ? 'bg-gray-900' : '' }}">
            Beli Langganan
        </a>
    </li>
    <li class="mb-2">
        <a href="{{ route('chat.index') }}"
            class="block p-2 rounded hover:bg-gray-700 {{ request()->routeIs('chat.*') ? 'bg-gray-900' : '' }}">
            Chat dengan PT
        </a>
    </li>

    {{-- <li class="mb-2">
        <a href="#" class="block p-2 rounded hover:bg-gray-700">
            Jadwal Latihan
        </a>
    </li>
    <li class="mb-2">
        <a href="#" class="block p-2 rounded hover:bg-gray-700">
            Langganan dan Riwayat Pembayaran
        </a>
    </li>
    <li class="mb-2">
        <a href="#" class="block p-2 rounded hover:bg-gray-700">
            Visit Gym
        </a>
    </li>
    <li class="mb-2">
        <a href="#" class="block p-2 rounded hover:bg-gray-700">
            Pesan
        </a>
    </li> --}}
    {{-- <li class="mb-2">
        <a href="{{ route('pelanggan.riwayat') }}" class="block p-2 rounded hover:bg-gray-700">
            Riwayat Saya
        </a>
    </li>
    <li class="mb-2">
        <a href="{{ route('pelanggan.jadwal.latihan') }}" class="block p-2 rounded hover:bg-gray-700">
            Jadwal Latihan
        </a>
    </li>
    <li class="mb-2">
        <a href="{{ route('pelanggan.chat') }}" class="block p-2 rounded hover:bg-gray-700">
            Pesan
        </a>
    </li>
    <li class="mb-2">
        <a href="#" class="block p-2 rounded hover:bg-gray-700">
            Daftar Pelanggan
        </a>
    </li> --}}
</ul>