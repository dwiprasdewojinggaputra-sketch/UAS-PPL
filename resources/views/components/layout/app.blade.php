@props(['title' => null, 'description' => null])

<!DOCTYPE html>
<html lang="id" class="h-full scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ $title ? $title . ' | Dilesin Academy' : 'Dilesin Academy - Kursus Pemrograman, Bimbel & Pelatihan Digital' }}</title>
    <meta name="description" content="{{ $description ?? 'Platform kursus pemrograman, bootcamp IT, dan bimbingan belajar Dilesin Academy Purwokerto dengan materi praktis, tutor berpengalaman, dan project-based learning.' }}">

    <!-- Google Fonts: Plus Jakarta Sans -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Alpine.js -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles

    <style>
        [x-cloak] { display: none !important; }
    </style>
</head>
<body class="flex flex-col min-h-screen bg-slate-50 text-slate-800 antialiased selection:bg-blue-600 selection:text-white">
    <!-- Navbar Component -->
    <x-navbar />

    <!-- Global Toast Notifications -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 w-full pt-4">
        <x-alert />
    </div>

    <!-- Main Content Slot -->
    <main class="flex-grow">
        {{ $slot }}
    </main>

    <!-- Floating WhatsApp Help Button -->
    <aside aria-label="Bantuan WhatsApp" class="fixed bottom-6 right-6 z-40">
        <a href="https://wa.me/6282220749747?text=Halo%20Admin%20Dilesin%20Academy,%20saya%20ingin%20konsultasi%20program%20belajar" 
           target="_blank" 
           rel="noopener"
           class="group flex items-center gap-2.5 px-4 py-3 rounded-full bg-emerald-500 hover:bg-emerald-600 text-white font-bold text-sm shadow-xl hover:shadow-emerald-500/30 transition-all duration-300 hover:scale-105 active:scale-95">
            <svg class="w-5 h-5 fill-white" viewBox="0 0 24 24">
                <path d="M12.031 6.172c-3.181 0-5.767 2.586-5.768 5.766-.001 1.298.38 2.27 1.019 3.287l-.711 2.598 2.664-.698c.97.531 1.769.82 2.796.821 3.18 0 5.767-2.587 5.767-5.766.001-3.182-2.585-5.768-5.767-5.768zm0 10.421c-.887 0-1.636-.25-2.342-.668l-.168-.099-1.741.457.464-1.697-.109-.174c-.456-.724-.698-1.503-.697-2.472.001-2.569 2.09-4.658 4.66-4.658 2.568 0 4.657 2.089 4.658 4.659-.001 2.57-2.09 4.659-4.661 4.659zm9.969-4.658c0 5.514-4.486 10-10 10-1.758 0-3.411-.456-4.856-1.254l-5.144 1.348 1.373-5.018c-.876-1.488-1.373-3.228-1.373-5.076 0-5.514 4.486-10 10-10s10 4.486 10 10z"/>
            </svg>
            <span class="hidden sm:inline">Konsultasi Belajar</span>
        </a>
    </aside>

    <!-- Footer Component -->
    <x-footer />

    @livewireScripts
</body>
</html>
