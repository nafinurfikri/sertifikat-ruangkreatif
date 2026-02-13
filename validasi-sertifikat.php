<!DOCTIPE html>
<html>
<head>
<meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <!-- The above 3 meta tags *must* come first in the head; any other head content must come *after* these tags -->
    <meta name="description" content="">
    <meta name="author" content="">
    <link rel="icon" href="assets/img/logo.png">

    <title>Cek Validasi Sertifikat RKSchool</title>

    <!-- Tailwind CSS -->
	<link href="./assets/css/output.css" rel="stylesheet">
</head>
<body>
	  <!-- HALAMAN HOME -->
    <div id="page-home" class="page active flex flex-col">
        <!-- Header -->
        <header class="bg-white border-b border-gray-200 px-6 py-4">
            <div class="max-w-lg mx-auto text-center">
                <div class="flex items-center justify-center gap-2 mb-2">
                    <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path>
                    </svg>
                    <h1 class="text-xl font-semibold text-gray-900">
                        Cek Validasi Sertifikat RKSchool
                    </h1>
                </div>
                <p class="text-sm text-gray-600">
                    Scan QR Code untuk verifikasi
                </p>
            </div>
        </header>

        <!-- Content -->
        <div class="flex-1 flex items-center justify-center px-6 py-8">
            <div class="max-w-md w-full">
                
                <!-- Ilustrasi -->
                <div class="text-center mb-8 animate-fadeIn">
                    <div class="inline-flex items-center justify-center w-32 h-32 bg-blue-50 rounded-full mb-4">
                        <div class="relative">
                            <svg class="w-16 h-16 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"></path>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z"></path>
                            </svg>
                            <div class="absolute -top-2 -right-2 w-8 h-8 bg-green-500 rounded-full flex items-center justify-center">
                                <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                </svg>
                            </div>
                        </div>
                    </div>
                    <h2 class="text-2xl font-semibold text-gray-900 mb-2">
                        Verifikasi Sertifikat
                    </h2>
                    <p class="text-gray-600">
                        Pastikan keaslian sertifikat Anda dengan mudah
                    </p>
                </div>

                <!-- Tombol Utama -->
				 <a href="./validasi-ijazah">
					<button
						onclick="showPage('scan')"
						class="w-full bg-blue-600 hover:bg-blue-700 text-white font-semibold py-4 px-6 rounded-lg flex items-center justify-center gap-3 mb-6 btn-primary cursor-pointer"
						style="min-height: 56px;"
					>
						<svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
							<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"></path>
							<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z"></path>
						</svg>
						Scan Sertifikat
					</button>
				</a>

                <!-- Opsi Alternatif -->
                <div class="text-center mb-6">
                    <p class="text-sm text-gray-600 mb-3">Tidak bisa scan?</p>
                    <a href="./validasi-ijazah/form.php">
                        <button
                            onclick="showPage('manual')"
                            class="text-blue-600 hover:text-blue-700 font-medium text-sm underline cursor-pointer"
                        >
                            Masukkan Kode Sertifikat
                        </button>
                    </a>
                </div>

                <!-- Info tambahan -->
                <div class="bg-blue-50 border border-blue-100 rounded-lg p-4">
                    <div class="flex items-start gap-3">
                        <div class="">
                            <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path>
                            </svg>
                        </div>
                        <div>
                            <h3 class="text-sm font-semibold text-gray-900 mb-1">
                                Cara Verifikasi
                            </h3>
                            <ol class="text-sm text-gray-600 space-y-1">
                                <li>1. Tap tombol "Scan Sertifikat"</li>
                                <li>2. Arahkan kamera ke QR Code</li>
                                <li>3. Lihat hasil verifikasi</li>
                            </ol>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Footer -->
        <footer class="bg-white border-t border-gray-200 px-6 py-4 ">
            <div class="max-w-lg mx-auto text-center">
                <p class="text-xs text-gray-500">
                    Powered by <a href="https://www.school.ruangkreatif.com" target="_blank" class="cursor-pointer text-blue-600 hover:underline">PT. Techno Innovation Group</a>
                </p>
            </div>
        </footer>
    </div>	
</body>
</html>
