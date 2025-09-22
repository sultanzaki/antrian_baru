<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>{{ $websiteData->nama }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,600,700,800,900&display=swap" rel="stylesheet" />

        <livewire:styles />
        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])

    </head>
    <body class="bg-green-600">
        <livewire:touchsreen-antrian />

        <livewire:scripts />
        <script src="https://js.pusher.com/8.2.0/pusher.min.js"></script>
        <script>
            // Enable pusher logging - don't include this in production
            Pusher.logToConsole = true;

            var pusher = new Pusher('6e7fbb5f101ebb08fe89', {
                cluster: 'ap1'
            });

            var channel = pusher.subscribe('panggil-channel');
            channel.bind('panggil-event', function(data) {
                // Assuming data received is in the format { nomor_antrian: '#A0051#' }
                console.log('Original Pusher data:', data);

                // Transform the data to the desired format
                var formattedData = [{ nomor_antrian: data.nomor_antrian.replace(/#/g, '') }];
                console.log('Formatted Pusher data:', formattedData);

                // Send the formatted data to Electron
                if (window.sendSerialData) {
                    console.log('Sending formatted Pusher data to Electron:', formattedData);
                    window.sendSerialData(formattedData);
                }
            });
        </script>

        <script>
            document.addEventListener('livewire:init', function () {
                Livewire.on('send-serial-data', function (data) {
                    try {
                        if (window.sendSerialData) {
                            console.log('Sending data from web:', data);
                            window.sendSerialData(data);
                        } else {
                            throw new Error('Fungsi sendSerialData tidak tersedia');
                        }
                    } catch (error) {
                        console.error('Error sending serial data:', error.message);
                    }
                });
            });
        </script>
        <script>
            // Periksa apakah electronAPI tersedia
            if (window.electronAPI) {
                console.log('Electron API tersedia');

                // Tangani status serial
                window.electronAPI.onSerialStatus((event, status) => {
                    console.log('Raw Status Serial:', status); // Log status mentah
                    if (status && typeof status === 'object' && status.message) {
                        console.log('Status Serial:', status.message);
                        // Di sini Anda bisa memperbarui UI untuk menampilkan status koneksi
                        document.getElementById('statusSerial').textContent = status.message;
                    } else {
                        console.error('Status tidak valid:', status);
                    }
                });

                // Fungsi untuk mengirim data serial
                window.sendSerialData = function(data) {
                    console.log('Sending data:', data);
                    window.electronAPI.sendSerialData(data);
                };
            } else {
                console.error('Electron API tidak tersedia');
                // Fallback untuk browser biasa jika diperlukan
            }

            // Tambahkan ini untuk debugging
            console.log('Window object:', window);
            console.log('electronAPI object:', window.electronAPI);
        </script>
    </body>
</html>
