<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Presensi Kunjungan') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    
                    <h3 class="text-lg font-medium mb-2">Scan QR Code di Meja Kasir</h3>
                    <p class="text-sm text-gray-600 dark:text-gray-400 mb-4">
                        Arahkan kamera Anda ke QR Code untuk melakukan presensi.
                    </p>

                    <div id="qr-reader" class="w-full border-2 border-dashed border-gray-400 rounded-lg overflow-hidden"></div>

                    <div id="qr-result" class="mt-4 text-center font-medium"></div>

                </div>
            </div>
        </div>
    </div>

    @push('scripts')
    <script src="https://unpkg.com/html5-qrcode" type="text/javascript"></script>

    <script>
        document.addEventListener('DOMContentLoaded', (event) => {
            const resultText = document.getElementById('qr-result');
            let isScanning = true; // Flag untuk mencegah multiple scan

            function onScanSuccess(decodedText, decodedResult) {
                // Dipanggil saat QR code berhasil terdeteksi
                
                if (!isScanning) return; // Jika sedang memproses, abaikan
                isScanning = false; // Set flag
                
                resultText.innerHTML = `<span class="text-yellow-500">Memvalidasi kode...</span>`;
                
                // Hentikan scanner
                html5QrcodeScanner.clear();

                // 4. Kirim hasil scan ke Backend (Laravel)
                fetch('{{ route("pelanggan.kunjungan.store") }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}' // Token Keamanan Laravel
                    },
                    body: JSON.stringify({
                        qr_code: decodedText // Kirim teks hasil scan
                    })
                })
                .then(response => response.json())
                .then(data => {
                    // 5. Tampilkan hasil dari Backend
                    if (data.success) {
                        resultText.innerHTML = `<span class="text-2xl text-green-500">${data.message}</span>`;
                    } else {
                        resultText.innerHTML = `<span class="text-2xl text-red-500">${data.message}</span>`;
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    resultText.innerHTML = `<span class="text-red-500">Error: Tidak dapat terhubung ke server.</span>`;
                });
            }

            function onScanFailure(error) {
                // Abaikan error (misal: "QR code not found")
            }

            // 6. Inisialisasi Scanner
            let html5QrcodeScanner = new Html5QrcodeScanner(
                "qr-reader", // ID div
                { 
                    fps: 10, // Frames per second
                    qrbox: { width: 250, height: 250 } // Ukuran kotak scan
                },
                false // false = verbose, true = quiet
            );
            html5QrcodeScanner.render(onScanSuccess, onScanFailure);
        });
    </script>
    @endpush

</x-app-layout>