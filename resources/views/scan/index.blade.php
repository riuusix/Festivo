@extends('layouts.app')

@section('content')
    <div class="max-w-md mx-auto px-4 sm:px-6 lg:px-8 mt-6">

        <div class="text-center mb-6">
            <h2 class="text-3xl font-extrabold text-gray-900 tracking-tight">Gatekeeper<span class="text-indigo-600">.</span>
            </h2>
            <p class="text-sm text-gray-500">Secure Event Validation System</p>
        </div>

        <div class="bg-gray-900 rounded-3xl shadow-2xl overflow-hidden relative border border-gray-800">

            <div class="absolute top-0 left-0 w-full p-4 z-10 bg-gradient-to-b from-black/80 to-transparent">
                <div class="flex justify-between items-center text-white/90">
                    <span class="text-xs font-mono uppercase tracking-widest border border-white/30 px-2 py-1 rounded">Live
                        Cam</span>
                    <span class="text-xs font-mono animate-pulse text-red-400">● REC</span>
                </div>
            </div>

            <div class="p-0 relative">
                <div id="reader" class="w-full bg-black" style="min-height: 400px; object-fit: cover;"></div>

                <div id="camera-error"
                    class="hidden absolute inset-0 bg-gray-900 flex flex-col items-center justify-center text-center p-6 z-20">
                    <svg class="w-16 h-16 text-gray-600 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M18.364 18.364A9 9 0 005.636 5.636m12.728 12.728A9 9 0 015.636 5.636m12.728 12.728L5.636 5.636">
                        </path>
                    </svg>
                    <p class="text-gray-400 font-medium">Kamera tidak dapat diakses.</p>
                    <p class="text-xs text-gray-600 mt-2">Pastikan izin diberikan atau gunakan tombol upload di bawah.</p>
                </div>
            </div>

            <div class="bg-gray-800 p-6 rounded-t-3xl -mt-6 relative z-10 border-t border-gray-700">
                <div class="flex justify-center -mt-10 mb-4">
                    <div class="w-12 h-1 bg-gray-600 rounded-full"></div>
                </div>

                <input type="file" id="qr-input-file" accept="image/*" class="hidden">
                <button onclick="document.getElementById('qr-input-file').click()"
                    class="w-full bg-indigo-600 hover:bg-indigo-500 text-white font-bold py-4 rounded-xl transition shadow-lg shadow-indigo-500/30 flex items-center justify-center gap-2 group">
                    <svg class="w-6 h-6 group-hover:scale-110 transition" fill="none" stroke="currentColor"
                        viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z">
                        </path>
                    </svg>
                    Upload QR Image
                </button>
            </div>
        </div>

        <div id="result-area"
            class="fixed inset-0 bg-black/90 z-50 hidden flex items-center justify-center p-4 backdrop-blur-sm">
            <div class="bg-white rounded-3xl w-full max-w-sm overflow-hidden shadow-2xl transform transition-all scale-100">
                <div id="result-header" class="p-8 text-center">
                    <div id="result-icon" class="text-6xl mb-4 animate-bounce"></div>
                    <h3 id="result-title" class="text-3xl font-black text-gray-900 tracking-tighter uppercase"></h3>
                    <p id="result-desc" class="text-lg font-medium mt-2 leading-snug"></p>

                    <div id="result-user" class="mt-6 bg-gray-50 p-4 rounded-xl border border-gray-100 hidden">
                        <p class="text-xs text-gray-400 uppercase font-bold tracking-wider">Pemilik Tiket</p>
                        <p id="user-name" class="text-xl font-bold text-gray-800"></p>
                    </div>
                </div>

                <div class="p-4 bg-gray-50 border-t border-gray-100">
                    <button onclick="resetScannerUI()"
                        class="w-full py-4 rounded-xl font-bold text-white shadow-lg transition transform hover:scale-[1.02]"
                        id="action-btn">
                        Scan Next &rarr;
                    </button>
                </div>
            </div>
        </div>

    </div>

    <script src="https://unpkg.com/html5-qrcode" type="text/javascript"></script>
    <script>
        const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
        const html5QrCode = new Html5Qrcode("reader");
        let isProcessing = false;

        // --- LOGIC KAMERA (Sama seperti sebelumnya, cuma beda handling UI) ---
        function startCamera() {
            const config = {
                fps: 10,
                qrbox: {
                    width: 250,
                    height: 250
                }
            };
            html5QrCode.start({
                    facingMode: "environment"
                }, config, onScanSuccess)
                .catch(err => {
                    html5QrCode.start({
                            facingMode: "user"
                        }, config, onScanSuccess)
                        .catch(() => {
                            document.getElementById('camera-error').classList.remove('hidden');
                        });
                });
        }

        document.getElementById('qr-input-file').addEventListener('change', e => {
            if (e.target.files.length == 0) return;
            html5QrCode.scanFile(e.target.files[0], true)
                .then(onScanSuccess)
                .catch(err => alert("QR Code tidak terbaca."));
        });

        function onScanSuccess(decodedText) {
            if (isProcessing) return;
            isProcessing = true;
            try {
                html5QrCode.stop();
            } catch (e) {}

            // Sound Effect
            new Audio('https://media.geeksforgeeks.org/wp-content/uploads/20190531135120/beep.mp3').play();

            // Kirim ke Backend
            fetch("{{ route('scan.validate') }}", {
                    method: "POST",
                    headers: {
                        "Content-Type": "application/json",
                        "X-CSRF-TOKEN": csrfToken
                    },
                    body: JSON.stringify({
                        qr_code: decodedText
                    })
                })
                .then(response => response.json())
                .then(data => showResult(data))
                .catch(() => {
                    isProcessing = false;
                    location.reload();
                });
        }

        // --- FUNGSI TAMPILAN HASIL (UI BARU) ---
        function showResult(data) {
            const modal = document.getElementById('result-area');
            const header = document.getElementById('result-header');
            const icon = document.getElementById('result-icon');
            const title = document.getElementById('result-title');
            const desc = document.getElementById('result-desc');
            const btn = document.getElementById('action-btn');
            const userBox = document.getElementById('result-user');
            const userName = document.getElementById('user-name');

            modal.classList.remove('hidden'); // Munculkan Modal

            if (data.status === 'success') {
                // Style VALID (Hijau)
                icon.innerHTML = '✅';
                title.innerText = 'ACCESS GRANTED';
                title.className = "text-3xl font-black text-green-600 tracking-tighter uppercase";
                desc.innerText = data.message;
                desc.className = "text-lg font-medium text-green-800 mt-2";

                btn.className =
                    "w-full py-4 rounded-xl font-bold text-white shadow-lg transition transform hover:scale-[1.02] bg-green-600 hover:bg-green-700";

                userBox.classList.remove('hidden');
                userName.innerText = data.user;
            } else {
                // Style INVALID (Merah)
                icon.innerHTML = '⛔';
                title.innerText = 'ACCESS DENIED';
                title.className = "text-3xl font-black text-red-600 tracking-tighter uppercase";
                desc.innerText = data.message;
                desc.className = "text-lg font-medium text-red-800 mt-2";

                btn.className =
                    "w-full py-4 rounded-xl font-bold text-white shadow-lg transition transform hover:scale-[1.02] bg-red-600 hover:bg-red-700";

                userBox.classList.add('hidden');
            }
        }

        function resetScannerUI() {
            location.reload();
        }

        startCamera();
    </script>
@endsection
