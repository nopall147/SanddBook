<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SanddBook - Guest Services</title>
    
    <!-- Fonts & Styles -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js" defer></script>

    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
        [x-cloak] { display: none !important; }
        
        .glass-nav { 
            background: rgba(255, 255, 255, 0.85); 
            backdrop-filter: blur(12px); 
            -webkit-backdrop-filter: blur(12px);
        }
        
        .glass-panel {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(16px);
            border: 1px solid rgba(255, 255, 255, 0.5);
        }

        .text-gradient {
            background: linear-gradient(to right, #2563eb, #1e40af);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }
    </style>
</head>
<body class="bg-slate-50 text-slate-800 antialiased overflow-x-hidden">

    <!-- Navbar yang Konsisten dengan Welcome Page -->
    <nav class="glass-nav shadow-sm sticky top-0 z-50 border-b border-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-20 items-center">
                <a href="{{ route('home') }}" class="flex items-center gap-2 group">
                    <div class="w-10 h-10 bg-gradient-to-br from-blue-600 to-blue-800 rounded-xl flex items-center justify-center text-white shadow-lg group-hover:rotate-6 transition-all">
                        <i class="fa-solid fa-hotel"></i>
                    </div>
                    <div class="text-2xl font-black tracking-tighter text-blue-700">
                        Nopall<span class="text-slate-900">Hotel</span>
                    </div>
                </a>
                
                <div class="flex items-center space-x-6">
                    <a href="{{ route('home') }}" class="text-slate-500 font-bold text-xs uppercase tracking-widest hover:text-blue-600 transition-colors">
                        <i class="fa-solid fa-arrow-left mr-2"></i> Kembali ke Home
                    </a>
                    
                    @auth
                        <div class="flex items-center gap-3 bg-slate-100/50 py-1.5 px-4 rounded-full border border-slate-200">
                            <span class="text-xs font-bold text-slate-700">{{ Auth::user()->name }}</span>
                            <div class="w-8 h-8 bg-blue-600 text-white rounded-full flex items-center justify-center text-xs">
                                <i class="fa-solid fa-user"></i>
                            </div>
                        </div>
                    @endauth
                </div>
            </div>
        </div>
    </nav>

    <!-- Konten Utama -->
    <main class="min-h-[calc(100vh-80px)]">
        @yield('content')
    </main>

    <!-- Footer Minimalis -->
    <footer class="bg-white border-t border-slate-200 py-12 mt-20">
        <div class="max-w-7xl mx-auto px-6 text-center">
            <div class="text-xl font-black tracking-tighter mb-2 text-slate-400">
                Sandd<span class="text-blue-500">Book</span>
            </div>
            <p class="text-slate-400 text-[10px] font-bold uppercase tracking-[0.4em]">
                © 2026 SanddBook Luxury Resorts. ALL RIGHTS RESERVED.
            </p>
        </div>
    </footer>

</body>
</html>