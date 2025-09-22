<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>{{ $websiteData->nama }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,600,700,800,900&display=swap" rel="stylesheet" />
        <link
            rel="stylesheet"
            href="https://cdn.jsdelivr.net/gh/lipis/flag-icons@7.2.3/css/flag-icons.min.css"
            />
        <style>
        @keyframes blink {
            0%, 100% { opacity: 1; }
            50% { opacity: 0; }
        }

        .animate-blink {
            animation: blink 1s ease-in-out 3; /* Adjust the duration and repetition as needed */
        }
        </style>


        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])

        <!-- Styles -->
        @livewireStyles

        <style>
            #videoPlayer {
                transition: opacity 0.5s ease-in-out;
            }
            .fade-out {
                opacity: 0;
            }
            .fade-in {
                opacity: 1;
            }
        </style>


    </head>
    <body>
        @livewire('t-v-antrian', ['playlistId' => 1])

        @livewireScripts
    </body>
</html>
