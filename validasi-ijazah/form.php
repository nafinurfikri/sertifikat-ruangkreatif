<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Validasi Sertifikat RKSchool</title>
    <link rel="icon" href="../assets/img/logo.png" />
    <link href="../assets/css/output.css" rel="stylesheet" />
</head>
<body>
    <div id="page-manual" class="page min-h-screen flex flex-col bg-white">
        <!-- Header -->
        <div class="bg-white border-b border-gray-200 px-4 py-4 flex items-center gap-3">
            <a href="../">
                <button 
                    class="w-10 h-10 rounded-lg bg-gray-100 hover:bg-gray-200 flex items-center justify-center transition-colors cursor-pointer"
                    style="min-height: 48px; min-width: 48px;"
                >
                    <svg class="w-5 h-5 text-gray-700" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
                    </svg>
                </button>
            </a>
            <h2 class="text-lg font-semibold text-gray-900">
                Input Kode Sertifikat
            </h2>
        </div>

        <!-- Content -->
        <div class="flex-1 px-6 py-8">
            <div class="max-w-md mx-auto">
                <form action="../cek.php" method="post">
                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        Nomor Sertifikat
                    </label>
                    <input
                        type="text"
                        id="manual-code"
                        name="noijazah"
                        placeholder="Masukkan nomor sertifikat Anda"
                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                        style="min-height: 48px;"
                    />
                    <p class="text-xs text-gray-500 mt-2">
                        Masukkan kode yang tertera pada sertifikat Anda
                    </p>
                    <button
                        onclick="verifyManual()"
                        class="w-full bg-blue-600 hover:bg-blue-700 text-white font-semibold py-4 px-6 rounded-lg btn-primary cursor-pointer mt-6"
                        style="min-height: 56px;"
                    >
                        Verifikasi Sekarang
                    </button>
                </form>
            </div>
        </div>
    </div>
</body>
</html>