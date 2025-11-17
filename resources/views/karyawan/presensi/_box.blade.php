<div class="bg-white dark:bg-gray-800 p-6 rounded-lg shadow-sm" 
     x-data="{ 
         isCheckingIn: false, 
         error: '',
         checkIn() {
             this.isCheckingIn = true;
             this.error = '';

             // 1. Minta lokasi GPS
             navigator.geolocation.getCurrentPosition(
                 (position) => {
                     // 2. Jika SUKSES, kirim form
                     document.getElementById('latitude').value = position.coords.latitude;
                     document.getElementById('longitude').value = position.coords.longitude;
                     document.getElementById('form-check-in').submit();
                 },
                 (err) => {
                     // 3. Jika GAGAL (izin ditolak, dll)
                     this.isCheckingIn = false;
                     if(err.code == 1) {
                         this.error = 'Error: Izin lokasi ditolak. Harap izinkan akses lokasi.';
                     } else {
                         this.error = 'Error: Tidak bisa mendapatkan lokasi. Pastikan GPS aktif.';
                     }
                 }
             );
         }
     }">

    <h3 class="text-lg font-medium mb-4 text-gray-900 dark:text-gray-100">Presensi Harian</h3>

    <div x-show="error" x-text="error" class="mb-4 text-sm text-red-600"></div>

    @if (session('error_presensi'))
        <div class="mb-4 text-sm text-red-600">{{ session('error_presensi') }}</div>
    @endif

    @if ($presensiAktif)
        <div class="text-sm text-gray-600 dark:text-gray-400">
            Check-in pada: {{ $presensiAktif->waktu_masuk->format('H:i') }}
        </div>
        <form action="{{ route('presensi.checkout') }}" method="POST" class="mt-4">
            @csrf
            <button type="submit" 
                    class="w-full px-4 py-2 bg-red-600 border rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-red-500">
                Check-out
            </button>
        </form>
    @else
        <form id="form-check-in" action="{{ route('presensi.checkin') }}" method="POST">
            @csrf
            <input type="hidden" name="latitude" id="latitude">
            <input type="hidden" name="longitude" id="longitude">
        </form>

        <button type="button" @click="checkIn()" 
                :disabled="isCheckingIn"
                class="w-full px-4 py-2 bg-green-600 border rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-green-500"
                :class="{ 'opacity-50 cursor-wait': isCheckingIn }">
            <span x-show="!isCheckingIn">Check-in</span>
            <span x-show="isCheckingIn">Mendapatkan lokasi...</span>
        </button>
    @endif
</div>