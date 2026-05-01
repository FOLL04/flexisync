<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laravel') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])

        <style>
            /* Styles globaux pour l'interface fixe */
            body {
                margin: 0;
                padding: 0;
                overflow-x: hidden;
            }

            /* Navigation fixe */
            .fixed-nav {
                position: fixed;
                top: 0;
                left: 256px;
                right: 0;
                z-index: 30;
                height: 64px;
                background: linear-gradient(135deg, #1e40af 0%, #3b82f6 100%);
                border-bottom: 1px solid #93c5fd;
            }

            /* Sidebar fixe */
            .fixed-sidebar {
                position: fixed;
                left: 0;
                top: 64px;
                bottom: 64px;
                width: 256px;
                z-index: 20;
                background: linear-gradient(135deg, #1e40af 0%, #3b82f6 100%);
                overflow-y: auto;
            }

            /* Footer fixe */
            .fixed-footer {
                position: fixed;
                bottom: 0;
                left: 0;
                right: 0;
                z-index: 30;
                height: 64px;
                background: linear-gradient(135deg, #1e40af 0%, #3b82f6 100%);
                border-top: 1px solid #93c5fd;
            }

            /* Contenu principal */
            .main-content-area {
                margin-left: 256px;
                margin-top: 64px;
                margin-bottom: 64px;
                min-height: calc(100vh - 128px);
                background-color: #f3f4f6;
            }

            /* Responsive */
            @media (max-width: 768px) {
                .fixed-nav,
                .fixed-sidebar {
                    display: none;
                }

                .main-content-area {
                    margin-left: 0;
                    margin-top: 64px;
                    margin-bottom: 64px;
                }

                .fixed-footer {
                    left: 0;
                }
            }

            /* Animations et transitions */
            .sidebar-link {
                transition: background-color 0.15s ease-in-out;
            }

            .sidebar-link:hover {
                background-color: #1d4ed8 !important;
            }
        </style>
    </head>
    <body class="font-sans antialiased">
        <div class="min-h-screen bg-gray-100">
            @include('layouts.navigation')

            <div class="flex pt-16">
                @include('layouts.sidebar')

                <div class="flex-1 flex flex-col min-h-screen">
                    @isset($header)
                        <header class="bg-white shadow">
                            <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
                                {{ $header }}
                            </div>
                        </header>
                    @endisset

                    <main class="flex-1 main-content-area">
                        {{ $slot }}
                    </main>
                </div>
            </div>

            @include('layouts.footer')
        </div>
</html>
