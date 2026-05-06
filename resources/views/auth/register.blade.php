<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - SanddBook Luxury</title>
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
<body class="relative flex items-center justify-center min-h-screen overflow-x-hidden py-12 font-sans">

    <div class="absolute inset-0 z-0">
        <img src="https://images.unsplash.com/photo-1571003123894-1f0594d2b5d9?ixlib=rb-4.0.3&auto=format&fit=crop&w=1920&q=80" 
             class="object-cover w-full h-full scale-105" alt="Hotel Pool Background">
        <div class="absolute inset-0 bg-blue-900/40 backdrop-blur-[2px]"></div>
    </div>

    <div class="relative z-10 w-full max-w-lg px-6 animate-fade-in">
        <div class="bg-white/90 backdrop-blur-xl p-10 rounded-[2.5rem] shadow-2xl border border-white/50">
            
            <div class="text-center mb-8">
                <div class="text-3xl font-black tracking-tighter text-blue-700 mb-1">
                    Sandd<span class="text-slate-900">Book</span>
                </div>
                <p class="text-slate-500 text-[10px] font-black uppercase tracking-[0.2em]">Start Your Luxury Journey</p>
            </div>

            @if($errors->any())
                <div class="mb-6 p-4 bg-red-50 border-l-4 border-red-500 text-red-700 text-xs rounded-r-lg">
                    <ul class="list-disc list-inside">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('register') }}" method="POST" class="space-y-4">
                @csrf
                
                <div>
                    <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-1.5 ml-1">Nama Lengkap</label>
                    <div class="relative group">
                        <i class="fa-solid fa-user absolute left-4 top-1/2 -translate-y-1/2 text-blue-500 group-focus-within:scale-110 transition-transform"></i>
                        <input type="text" name="name" value="{{ old('name') }}" 
                               class="w-full pl-12 pr-4 py-3.5 bg-slate-50 border border-slate-100 rounded-2xl focus:ring-2 focus:ring-blue-500 focus:bg-white outline-none font-semibold text-sm transition-all" 
                               placeholder="Nama Lengkap Anda" required>
                    </div>
                </div>

                <div>
                    <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-1.5 ml-1">Email Address</label>
                    <div class="relative group">
                        <i class="fa-solid fa-envelope absolute left-4 top-1/2 -translate-y-1/2 text-blue-500 group-focus-within:scale-110 transition-transform"></i>
                        <input type="email" name="email" value="{{ old('email') }}" 
                               class="w-full pl-12 pr-4 py-3.5 bg-slate-50 border border-slate-100 rounded-2xl focus:ring-2 focus:ring-blue-500 focus:bg-white outline-none font-semibold text-sm transition-all" 
                               placeholder="name@example.com" required>
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-1.5 ml-1">Password</label>
                        <div class="relative group">
                            <i class="fa-solid fa-lock absolute left-4 top-1/2 -translate-y-1/2 text-blue-500"></i>
                            <input type="password" name="password" 
                                   class="w-full pl-12 pr-4 py-3.5 bg-slate-50 border border-slate-100 rounded-2xl focus:ring-2 focus:ring-blue-500 focus:bg-white outline-none font-semibold text-sm transition-all" 
                                   placeholder="••••••••" required>
                        </div>
                    </div>
                    <div>
                        <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-1.5 ml-1">Konfirmasi</label>
                        <div class="relative group">
                            <i class="fa-solid fa-shield-check absolute left-4 top-1/2 -translate-y-1/2 text-blue-500"></i>
                            <input type="password" name="password_confirmation" 
                                   class="w-full pl-12 pr-4 py-3.5 bg-slate-50 border border-slate-100 rounded-2xl focus:ring-2 focus:ring-blue-500 focus:bg-white outline-none font-semibold text-sm transition-all" 
                                   placeholder="••••••••" required>
                        </div>
                    </div>
                </div>

                <button type="submit" 
                        class="w-full bg-blue-700 hover:bg-blue-800 text-white py-4 rounded-2xl font-black text-[10px] uppercase tracking-[0.2em] transition-all shadow-xl shadow-blue-200 active:scale-95 flex items-center justify-center group mt-4">
                    Buat Akun Sekarang
                    <i class="fa-solid fa-paper-plane ml-2 group-hover:translate-x-1 group-hover:-translate-y-1 transition-transform"></i>
                </button>
            </form>

            <div class="mt-8 pt-6 border-t border-slate-100 text-center">
                <p class="text-sm text-slate-500 font-medium">
                    Sudah memiliki akun? 
                    <a href="{{ route('login') }}" class="text-blue-700 font-black hover:text-blue-800 transition">Masuk</a>
                </p>
                <div class="mt-6 flex justify-center space-x-6">
                    <a href="{{ route('home') }}" class="text-[10px] font-black text-slate-400 hover:text-blue-600 transition uppercase tracking-widest">
                        <i class="fa-solid fa-house mr-1"></i> Home
                    </a>
                    <span class="text-slate-200">|</span>
                    <a href="#" class="text-[10px] font-black text-slate-400 hover:text-blue-600 transition uppercase tracking-widest">
                        Terms & Policy
                    </a>
                </div>
            </div>
        </div>

        <p class="text-center mt-8 text-white/60 text-[10px] font-black uppercase tracking-[0.4em]">
            &copy; 2026 SanddBook Luxury. Redefining Comfort.
        </p>
    </div>

</body>
</html>