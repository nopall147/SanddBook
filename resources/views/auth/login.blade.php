<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - SanddBook Luxury</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(-20px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .animate-fade-in { animation: fadeIn 0.8s ease-out; }
    </style>
</head>
<body class="relative flex items-center justify-center min-h-screen overflow-hidden font-sans">

    <div class="absolute inset-0 z-0">
        <img src="https://images.unsplash.com/photo-1571896349842-33c89424de2d?ixlib=rb-4.0.3&auto=format&fit=crop&w=1920&q=80" 
             class="object-cover w-full h-full scale-105" alt="Hotel Background">
        <div class="absolute inset-0 bg-blue-900/40 backdrop-blur-[2px]"></div>
    </div>

    <div class="relative z-10 w-full max-w-md px-6 animate-fade-in">
        <div class="bg-white/90 backdrop-blur-xl p-10 rounded-[2.5rem] shadow-2xl border border-white/50">
            
            <div class="text-center mb-8">
                <div class="text-3xl font-black tracking-tighter text-blue-700 mb-1">
                    Sandd<span class="text-slate-900">Book</span>
                </div>
                <p class="text-slate-500 text-xs font-bold uppercase tracking-[0.2em]">Welcome Back, Explorer</p>
            </div>

            @if(session('success')) 
                <div class="mb-6 p-4 bg-green-50 border-l-4 border-green-500 text-green-700 text-sm rounded-r-lg">
                    <i class="fa-solid fa-circle-check mr-2"></i> {{ session('success') }}
                </div>
            @endif

            @if($errors->any())
                <div class="mb-6 p-4 bg-red-50 border-l-4 border-red-500 text-red-700 text-sm rounded-r-lg">
                    <i class="fa-solid fa-circle-exclamation mr-2"></i> {{ $errors->first() }}
                </div>
            @endif

            <form action="{{ route('login') }}" method="POST" class="space-y-5">
                @csrf
                
                <div>
                    <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2 ml-1">Email Address</label>
                    <div class="relative group">
                        <i class="fa-solid fa-envelope absolute left-4 top-1/2 -translate-y-1/2 text-blue-500 group-focus-within:scale-110 transition-transform"></i>
                        <input type="email" name="email" value="{{ old('email') }}" 
                               class="w-full pl-12 pr-4 py-4 bg-slate-50 border border-slate-100 rounded-2xl focus:ring-2 focus:ring-blue-500 focus:bg-white outline-none font-semibold text-sm transition-all" 
                               placeholder="name@example.com" required>
                    </div>
                </div>

                <div>
                    <div class="flex justify-between items-center mb-2 ml-1">
                        <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest">Password</label>
                        <a href="#" class="text-[10px] font-bold text-blue-600 hover:underline">Lupa Password?</a>
                    </div>
                    <div class="relative group">
                        <i class="fa-solid fa-lock absolute left-4 top-1/2 -translate-y-1/2 text-blue-500 group-focus-within:scale-110 transition-transform"></i>
                        <input type="password" name="password" 
                               class="w-full pl-12 pr-4 py-4 bg-slate-50 border border-slate-100 rounded-2xl focus:ring-2 focus:ring-blue-500 focus:bg-white outline-none font-semibold text-sm transition-all" 
                               placeholder="••••••••" required>
                    </div>
                </div>

                <button type="submit" 
                        class="w-full bg-blue-700 hover:bg-blue-800 text-white py-4 rounded-2xl font-black text-xs uppercase tracking-widest transition-all shadow-xl shadow-blue-200 active:scale-95 flex items-center justify-center group">
                    Masuk ke Akun
                    <i class="fa-solid fa-arrow-right ml-2 group-hover:translate-x-1 transition-transform"></i>
                </button>
            </form>

            <div class="mt-8 pt-6 border-t border-slate-100 text-center">
                <p class="text-sm text-slate-500 font-medium">
                    Belum punya akun? 
                    <a href="{{ route('register') }}" class="text-blue-700 font-black hover:text-blue-800 transition">Daftar Sekarang</a>
                </p>
                <a href="{{ route('home') }}" class="inline-block mt-6 text-xs font-bold text-slate-400 hover:text-blue-600 transition">
                    <i class="fa-solid fa-house mr-1"></i> Kembali ke Beranda
                </a>
            </div>
        </div>

        <p class="text-center mt-8 text-white/60 text-[10px] font-bold uppercase tracking-[0.3em]">
            &copy; 2026 SanddBook Luxury. Luxury & Comfort.
        </p>
    </div>

</body>
</html>