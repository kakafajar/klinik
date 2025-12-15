<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Klinik Modern Care - Layanan Kesehatan Premium</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: "#0f172a",
                        secondary: "#e0f2fe",
                        accent: "#10b981",
                    },
                    fontFamily: {
                        sans: ['Inter', 'sans-serif'],
                    },
                    boxShadow: {
                        'soft': '0 4px 20px -2px rgba(0, 0, 0, 0.05)',
                    }
                }
            }
        }
    </script>
    <style type="text/tailwindcss">
        @layer components {
            .glass-card {
                @apply bg-white/80 backdrop-blur-md border border-white/20 shadow-lg;
            }
            .btn-primary {
                @apply bg-emerald-500 hover:bg-emerald-600 text-white font-semibold py-3 px-8 rounded-full transition-all duration-300 shadow-lg hover:shadow-emerald-500/30;
            }
            .btn-outline {
                @apply border-2 border-slate-900 text-slate-900 hover:bg-slate-900 hover:text-white font-semibold py-3 px-8 rounded-full transition-all duration-300;
            }
        }
    </style>
    <script src="https://unpkg.com/lucide@latest"></script>
    <style>
        /* Custom scrollbar for Webkit */
        ::-webkit-scrollbar {
            width: 8px;
        }
        ::-webkit-scrollbar-track {
            background: #f1f5f9;
        }
        ::-webkit-scrollbar-thumb {
            background: #cbd5e1;
            border-radius: 4px;
        }
        ::-webkit-scrollbar-thumb:hover {
            background: #94a3b8;
        }
    </style>
</head>
<body class="font-sans text-slate-600 antialiased bg-slate-50">

<!-- Navigation -->
<nav class="fixed w-full z-50 transition-all duration-300 bg-white/80 backdrop-blur-md border-b border-slate-100" id="navbar">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between items-center h-20">
            <!-- Logo -->
            <div class="flex-shrink-0 flex items-center gap-2">
                <div class="w-10 h-10 bg-gradient-to-br from-emerald-400 to-emerald-600 rounded-xl flex items-center justify-center text-white shadow-lg shadow-emerald-500/20">
                    <i data-lucide="plus" class="w-6 h-6"></i>
                </div>
                <span class="font-bold text-xl tracking-tight text-slate-900">Modern<span class="text-emerald-500">Care</span></span>
            </div>

            <!-- Desktop Menu -->
            <div class="hidden md:flex items-center space-x-8">
                <a href="#home" class="text-slate-600 hover:text-emerald-500 font-medium transition-colors">Beranda</a>
                <a href="#services" class="text-slate-600 hover:text-emerald-500 font-medium transition-colors">Layanan</a>
                <a href="#doctors" class="text-slate-600 hover:text-emerald-500 font-medium transition-colors">Dokter</a>
                <a href="#about" class="text-slate-600 hover:text-emerald-500 font-medium transition-colors">Tentang</a>
                <a href="#contact" class="btn-primary text-sm py-2.5 px-6 shadow-emerald-500/20">Buat Janji</a>
            </div>

            <!-- Mobile menu button -->
            <div class="md:hidden flex items-center">
                <button id="mobile-menu-btn" class="text-slate-600 hover:text-slate-900 focus:outline-none">
                    <i data-lucide="menu" class="w-6 h-6"></i>
                </button>
            </div>
        </div>
    </div>

    <!-- Mobile Menu Panel -->
    <div class="md:hidden hidden bg-white border-t border-slate-100 absolute w-full" id="mobile-menu">
        <div class="px-4 pt-2 pb-6 space-y-2 shadow-lg">
            <a href="#home" class="block px-3 py-3 text-slate-600 hover:text-emerald-500 hover:bg-slate-50 rounded-lg font-medium">Beranda</a>
            <a href="#services" class="block px-3 py-3 text-slate-600 hover:text-emerald-500 hover:bg-slate-50 rounded-lg font-medium">Layanan</a>
            <a href="#doctors" class="block px-3 py-3 text-slate-600 hover:text-emerald-500 hover:bg-slate-50 rounded-lg font-medium">Dokter</a>
            <a href="#about" class="block px-3 py-3 text-slate-600 hover:text-emerald-500 hover:bg-slate-50 rounded-lg font-medium">Tentang</a>
            <a href="#contact" class="block px-3 py-3 text-emerald-600 font-semibold hover:bg-emerald-50 rounded-lg">Buat Janji</a>
        </div>
    </div>
</nav>
