<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Verifikasi OTP - SanddBook Luxury</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
</head>
<body class="relative flex items-center justify-center min-h-screen py-12 font-sans">
    <!-- Background sama dengan Register -->
    <div class="absolute inset-0 z-0">
        <img src="https://images.unsplash.com/photo-1571003123894-1f0594d2b5d9?ixlib=rb-4.0.3&auto=format&fit=crop&w=1920&q=80" 
             class="object-cover w-full h-full" alt="Background">
        <div class="absolute inset-0 bg-blue-900/40 backdrop-blur-[2px]"></div>
    </div>

    <div class="relative z-10 w-full max-w-md px-6">
        <div class="bg-white/90 backdrop-blur-xl p-10 rounded-[2.5rem] shadow-2xl border border-white/50 text-center">
            <div class="mb-6">
                <i class="fa-solid fa-envelope-shield text-5xl text-blue-700 mb-4"></i>
                <h2 class="text-2xl font-black text-slate-900 tracking-tight">Verifikasi Email</h2>
                <p class="text-slate-500 text-sm mt-2">Masukkan 6 digit kode yang kami kirim ke email Anda.</p>
            </div>

            @if($errors->any())
                <div class="mb-4 text-red-500 text-xs font-bold">{{ $errors->first() }}</div>
            @endif

            <form action="{{ route('otp.verify') }}" method="POST" class="space-y-6">
                @csrf
                <input type="text" name="otp" maxlength="6" placeholder="000000"
                       class="w-full text-center text-3xl font-black tracking-[0.5em] py-4 bg-slate-50 border border-slate-200 rounded-2xl focus:ring-2 focus:ring-blue-500 outline-none transition-all" 
                       required autofocus>

                <button type="submit" 
                        class="w-full bg-blue-700 hover:bg-blue-800 text-white py-4 rounded-2xl font-black text-[10px] uppercase tracking-[0.2em] transition-all shadow-xl active:scale-95">
                    Verifikasi Akun
                </button>
            </form>

            <div class="mt-6">
                <p class="text-xs text-slate-500">
                    Tidak menerima kode? 
                    <a href="#" onclick="window.location.reload()" class="text-blue-700 font-bold">Kirim Ulang</a>
                </p>
            </div>
        </div>
    </div>
</body>
</html>