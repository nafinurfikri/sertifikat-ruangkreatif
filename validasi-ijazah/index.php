<!doctype html>
<html>
  <head>
    <meta charset="utf-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <title>Validasi Sertifikat RKSchool</title>
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <link rel="icon" href="../assets/img/logo.png" />
    <!-- Tailwind CSS -->
    <link href="../assets/css/output.css" rel="stylesheet" />
  </head>
  <body>
    <!-- HALAMAN SCAN QR -->
    <div id="page-scan" class="min-h-screen flex flex-col">
      <!-- Header dengan Tombol Back -->
      <div
        class="bg-white/95 backdrop-blur-sm px-4 py-3 flex items-center gap-3 relative z-10 border-b border-gray-200"
      >
        <a href="../">
          <button
          class="w-10 h-10 min-w-12 min-h-12 rounded-lg bg-gray-100 hover:bg-gray-200 flex items-center justify-center transition-colors cursor-pointer"
          >
              <svg
              class="w-5 h-5 text-gray-700"
              fill="none"
              stroke="currentColor"
              viewBox="0 0 24 24"
              >
              <path
              stroke-linecap="round"
              stroke-linejoin="round"
              stroke-width="2"
              d="M15 19l-7-7 7-7"
              ></path>
            </svg>
          </button>
        </a>
        <h2 class="text-base font-semibold text-gray-900">
          Scan QR Sertifikat
        </h2>
      </div>

      <!-- Scanner Container -->
      <div class="flex-1 flex items-center justify-center p-4">
        <div class="w-full max-w-xl">
          <!-- Camera Preview dengan Scanner Overlay -->
          <div
            class="p relative w-full aspect-square bg-black rounded-xl overflow-hidden shadow-2xl"
          >
            <!-- Canvas untuk Camera Feed -->
            <canvas
              class="absolute inset-0 w-full h-full object-cover"
            ></canvas>

            <!-- Overlay Gelap -->
            <!-- <div class="absolute inset-0 bg-black/60"></div> -->

            <!-- Scanner Frame Container -->
            <div
              class="absolute inset-0 flex items-center justify-center pointer-events-none"
            >
              <!-- Scanner Frame -->
              <div
                class="relative w-64 h-64 shadow-[0_0_0_9999px_rgba(0,0,0,0.5)]"
              >
                <!-- Corner Top Left -->
                <div
                  class="absolute top-0 left-0 w-12 h-12 border-t-4 border-l-4 border-white rounded-tl-lg pulse-corner"
                ></div>

                <!-- Corner Top Right -->
                <div
                  class="absolute top-0 right-0 w-12 h-12 border-t-4 border-r-4 border-white rounded-tr-lg pulse-corner"
                ></div>

                <!-- Corner Bottom Left -->
                <div
                  class="absolute bottom-0 left-0 w-12 h-12 border-b-4 border-l-4 border-white rounded-bl-lg pulse-corner"
                ></div>

                <!-- Corner Bottom Right -->
                <div
                  class="absolute bottom-0 right-0 w-12 h-12 border-b-4 border-r-4 border-white rounded-br-lg pulse-corner"
                ></div>
              </div>
            </div>

            <!-- Info Text -->
            <div
              class="absolute bottom-8 left-0 right-0 text-center px-4 pointer-events-none hidden md:block"
            >
              <p class="text-white text-sm font-medium drop-shadow-lg">
                Arahkan kamera ke QR Code
              </p>
            </div>
          </div>

          <!-- Camera Selection -->
          <div class="mt-6 px-4">
            <label class="block text-sm font-medium text-gray-700 mb-2"
              >Pilih Kamera</label
            >
            <select
              class="w-full px-4 py-3 bg-white border border-gray-300 rounded-lg shadow-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors"
            ></select>
          </div>

          <!-- Tips -->
          <div class="mt-6 px-4">
            <div class="bg-blue-50 border border-blue-200 rounded-lg p-4">
              <div class="flex gap-3">
                <svg
                  class="w-5 h-5 text-blue-500 mt-0.5"
                  fill="currentColor"
                  viewBox="0 0 20 20"
                >
                  <path
                    fill-rule="evenodd"
                    d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z"
                    clip-rule="evenodd"
                  ></path>
                </svg>
                <div class="text-sm text-blue-800">
                  <p class="font-semibold mb-1">Tips Scanning:</p>
                  <ul class="space-y-1 text-blue-700">
                    <li>• Pastikan QR Code terlihat jelas</li>
                    <li>• Jaga jarak 15-30 cm dari kamera</li>
                    <li>• Hindari cahaya yang terlalu terang</li>
                  </ul>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>


    <!-- Js Lib -->
    <script type="text/javascript" src="js/jquery.js"></script>
    <script type="text/javascript" src="js/qrcodelib.js"></script>
    <script type="text/javascript" src="js/webcodecamjquery.js"></script>
    <script type="text/javascript">
      var arg = {
        resultFunction: function (result) {
          //$('.hasilscan').append($('<input name="noijazah" value=' + result.code + ' readonly><input type="submit" value="Cek"/>'));
          // $.post("../cek.php", { noijazah: result.code} );
          var redirect = "../cek.php";
          $.redirectPost(redirect, { noijazah: result.code });
        },
      };

      var decoder = $("canvas")
        .WebCodeCamJQuery(arg)
        .data().plugin_WebCodeCamJQuery;
      decoder.buildSelectMenu("select");
      decoder.play();
      /*  Without visible select menu
        decoder.buildSelectMenu(document.createElement('select'), 'environment|back').init(arg).play();
    */
      $("select").on("change", function () {
        decoder.stop().play();
      });

      // jquery extend function
      $.extend({
        redirectPost: function (location, args) {
          var form = "";
          $.each(args, function (key, value) {
            form +=
              '<input type="hidden" name="' + key + '" value="' + value + '">';
          });
          $('<form action="' + location + '" method="POST">' + form + "</form>")
            .appendTo("body")
            .submit();
        },
      });
    </script>
  </body>
</html>
