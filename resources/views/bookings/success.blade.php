<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pemesanan Berhasil - SanddBook</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
        .glass-panel { 
            background: rgba(255, 255, 255, 0.9); 
            backdrop-filter: blur(20px); 
            border: 1px solid rgba(255, 255, 255, 0.5); 
        }
        .success-gradient {
            background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%);
        }
    </style>
</head>
<body class="bg-slate-50 text-slate-800 antialiased">

    <div class="min-h-screen flex items-center justify-center px-6 py-12">
        <div class="max-w-xl w-full">
            
            <!-- Card Utama -->
            <div class="glass-panel p-10 md:p-14 rounded-[3.5rem] shadow-2xl shadow-blue-100 text-center relative overflow-hidden">
                
                <!-- Dekorasi Latar Belakang -->
                <div class="absolute -top-24 -right-24 w-48 h-48 bg-blue-50 rounded-full blur-3xl opacity-50"></div>
                <div class="absolute -bottom-24 -left-24 w-48 h-48 bg-emerald-50 rounded-full blur-3xl opacity-50"></div>

                <!-- Icon Sukses -->
                <div class="w-24 h-24 bg-emerald-500 text-white rounded-3xl flex items-center justify-center mx-auto mb-8 rotate-12 shadow-xl shadow-emerald-200">
                    <i class="fa-solid fa-check text-4xl -rotate-12"></i>
                </div>

                <h1 class="text-4xl font-black text-slate-900 mb-4 tracking-tight">Pemesanan Berhasil!</h1>
                <p class="text-slate-500 text-lg mb-10 leading-relaxed">
                    Konfirmasi reservasi Anda telah diproses. <br>
                    <span class="font-semibold text-slate-700">Struk PDF otomatis</span> telah dikirimkan ke email Anda.
                </p>
                
                <!-- Detail Box -->
                <div class="bg-slate-50/80 border border-slate-100 p-8 rounded-[2rem] mb-10 text-left space-y-4">
                    <div class="flex justify-between items-center">
                        <span class="text-xs font-bold uppercase tracking-widest text-slate-400">Order ID</span>
                        <span class="font-black text-slate-900">#DRG-{{ $booking->id }}</span>
                    </div>
                    <div class="h-px bg-slate-200/50 w-full"></div>
                    <div class="flex justify-between items-center">
                        <span class="text-xs font-bold uppercase tracking-widest text-slate-400">Total Pembayaran</span>
                        <span class="text-2xl font-black text-blue-600">Rp{{ number_format($booking->total_price, 0, ',', '.') }}</span>
                    </div>
                </div>

                <!-- Action Buttons -->
                <div class="space-y-4">
                    <a href="{{ route('home') }}" class="success-gradient block w-full py-5 text-white rounded-2xl font-black uppercase tracking-wider hover:scale-[1.02] transition-all shadow-xl shadow-blue-200 active:scale-95">
                        Kembali ke Beranda
                    </a>
                    
                    <p class="text-xs text-slate-400 font-medium">
                        Ada kendala? Hubungi resepsionis kami melalui WhatsApp.
                    </p>
                </div>
            </div>

            <!-- Footer Small -->
            <p class="text-center mt-10 text-slate-400 font-bold text-sm">
                &copy; 2026 SanddBook Luxury. All Rights Reserved.
            </p>
        </div>
    </div>

</body>
</html>