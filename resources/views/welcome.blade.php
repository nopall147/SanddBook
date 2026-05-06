<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SanddBook - Luxury & Comfort</title>
    
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">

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

        @keyframes zoom { from { transform: scale(1); } to { transform: scale(1.15); } }
        .animate-zoom { animation: zoom 25s infinite alternate ease-in-out; }
        
        .text-gradient {
            background: linear-gradient(to right, #2563eb, #1e40af);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .hover-card { 
            transition: all 0.5s cubic-bezier(0.4, 0, 0.2, 1); 
        }
        .hover-card:hover { 
            transform: translateY(-12px); 
            box-shadow: 0 30px 60px -15px rgba(30, 64, 175, 0.2); 
        }

        .custom-scrollbar::-webkit-scrollbar { width: 4px; }
        .custom-scrollbar::-webkit-scrollbar-track { background: transparent; }
        .custom-scrollbar::-webkit-scrollbar-thumb { background: #e2e8f0; border-radius: 10px; }
    </style>
</head>
<body class="bg-slate-50 text-slate-800 antialiased overflow-x-hidden">

 <nav class="glass-nav shadow-sm sticky top-0 z-50 border-b border-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-20 items-center">
            <a href="{{ route('home') }}" class="flex items-center gap-2 group">
                <div class="w-10 h-10 bg-gradient-to-br from-blue-600 to-blue-800 rounded-xl flex items-center justify-center text-white shadow-lg group-hover:rotate-6 transition-all">
                    <i class="fa-solid fa-hotel"></i>
                </div>
                <div class="text-2xl font-black tracking-tighter text-blue-700">
                    Sandd<span class="text-slate-900">Book</span>
                </div>
            </a>
            
            <div class="hidden md:flex space-x-8 font-bold items-center text-xs uppercase tracking-[0.15em]">
                <a href="{{ route('home') }}" class="{{ request()->routeIs('home') ? 'text-blue-600 border-b-2 border-blue-600' : 'text-slate-500' }} pb-1 hover:text-blue-600 transition-colors">Home</a>
                <a href="#rooms" class="text-slate-500 hover:text-blue-600 transition-colors">Rooms</a>
                <a href="#restaurant" class="text-slate-500 hover:text-blue-600 transition-colors">Restaurant</a>
                
                @auth
                    <div class="flex items-center space-x-4 pl-4 border-l border-slate-200">
                        @if(Auth::user()->role == 'admin')
                            <a href="{{ route('admin.index') }}" class="bg-red-500 text-white px-5 py-2.5 rounded-full text-[10px] font-black hover:bg-red-600 shadow-lg shadow-red-500/20 active:scale-95 transition-all">
                                <i class="fa-solid fa-gauge-high mr-2"></i>Admin
                            </a>
                        @elseif(Auth::user()->role == 'manager')
                            <a href="{{ route('manager.index') }}" class="bg-emerald-500 text-white px-5 py-2.5 rounded-full text-[10px] font-black hover:bg-emerald-600 shadow-lg shadow-emerald-500/20 active:scale-95 transition-all">
                                <i class="fa-solid fa-chart-line mr-2"></i>Manager
                            </a>
                        @endif

                        <a href="/profile" class="flex items-center gap-3 bg-slate-50 border border-slate-100 py-1.5 px-4 rounded-full group hover:bg-white transition-all">
                            <span class="text-xs font-bold text-slate-700">{{ Auth::user()->name }}</span>
                            <div class="w-8 h-8 bg-blue-600 text-white rounded-full flex items-center justify-center text-xs group-hover:scale-110 transition-transform">
                                <i class="fa-solid fa-user"></i>
                            </div>
                        </a>

                        <form method="POST" action="{{ route('logout') }}" class="inline">
                            @csrf
                            <button type="submit" class="w-10 h-10 flex items-center justify-center rounded-full bg-slate-100 text-slate-400 hover:bg-red-50 hover:text-red-600 border border-transparent hover:border-red-100 transition-all active:scale-90 shadow-sm" title="Logout">
                                <i class="fa-solid fa-power-off text-sm"></i>
                            </button>
                        </form>
                    </div>
                @else
                    <div class="flex items-center space-x-4 pl-4 border-l border-slate-200">
                        <a href="{{ route('login') }}" class="text-slate-600 font-bold hover:text-blue-600 px-4 transition-colors">Login</a>
                        <a href="{{ route('register') }}" class="bg-blue-700 text-white px-7 py-3 rounded-full font-black text-xs hover:bg-blue-800 shadow-xl shadow-blue-500/20 transition-all active:scale-95">Register</a>
                    </div>
                @endauth
            </div>
        </div>
    </div>
</nav>

  <header class="relative h-[85vh] min-h-[650px] flex items-center justify-center text-white">
    <div class="absolute inset-0 overflow-hidden z-0">
        <div class="absolute inset-0 bg-gradient-to-b from-slate-900/60 via-blue-900/40 to-slate-50 z-10"></div>
        <img src="https://images.unsplash.com/photo-1542314831-068cd1dbfeeb?auto=format&fit=crop&w=1920&q=80" 
             class="absolute inset-0 w-full h-full object-cover animate-zoom" alt="Luxury Hotel">
    </div>
    
    <div class="relative z-20 w-full max-w-5xl px-6 text-center" data-aos="fade-up" data-aos-duration="1200">
        <span class="inline-flex items-center gap-2 px-5 py-2 bg-white/10 backdrop-blur-md rounded-full text-[10px] font-black tracking-[0.4em] uppercase mb-8 border border-white/20 shadow-2xl">
            <i class="fa-solid fa-crown text-yellow-400"></i> The Ultimate Sanctuary
        </span>
        <h1 class="text-6xl md:text-8xl font-black mb-8 leading-tight drop-shadow-2xl">
            Elegansi Dalam <br> 
            <span class="text-gradient">Setiap Detik.</span>
        </h1>

        <div class="glass-panel rounded-[2.5rem] md:rounded-full shadow-2xl p-3 md:p-4 text-slate-800 max-w-5xl mx-auto mt-12 transform hover:scale-[1.02] transition-transform duration-500 border border-white/40">
            <form action="{{ route('rooms.index') }}" method="GET" class="flex flex-col md:flex-row items-center">
                
                <div class="w-full md:w-1/3 px-8 py-3 text-left relative group border-b md:border-b-0 md:border-r border-slate-200/60" 
                     x-data="{ open: false, selected: '{{ request('location') ?? 'Semua Wilayah' }}' }">
                    <label class="flex items-center gap-2 text-[10px] font-black text-blue-600 uppercase tracking-widest mb-2 transition-colors">
                        <i class="fa-solid fa-map-location-dot"></i> Destinasi
                    </label>
                    <div class="relative cursor-pointer" @click="open = !open" @click.away="open = false">
                        <div class="flex items-center justify-between">
                            <span class="font-bold text-sm text-slate-700 truncate mr-2" x-text="selected"></span>
                            <i class="fa-solid fa-chevron-down text-slate-300 text-xs transition-transform" :class="open ? 'rotate-180' : ''"></i>
                        </div>
                        <input type="hidden" name="location" :value="selected === 'Semua Wilayah' ? '' : selected">
                        
                        <div x-show="open" x-cloak x-transition 
                             class="absolute left-0 right-0 mt-4 bg-white/95 backdrop-blur-xl border border-slate-100 rounded-[1.5rem] shadow-2xl z-[100] p-2 text-left">
                            
                            <div @click="selected = 'Semua Wilayah'; open = false" 
                                 class="p-3 text-xs font-bold text-slate-500 hover:bg-blue-50 hover:text-blue-600 rounded-xl transition cursor-pointer mb-1">
                                 Semua Wilayah
                            </div>
                            
                            <div class="max-h-60 overflow-y-auto custom-scrollbar pr-1">
                                @foreach($locations as $loc)
                                <div @click="selected = '{{ $loc->location }}'; open = false" 
                                     class="p-3 text-xs font-bold text-slate-700 hover:bg-blue-600 hover:text-white rounded-xl transition cursor-pointer mb-1">
                                     {{ $loc->location }}
                                </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>

                <div class="w-full md:w-1/3 px-8 py-3 text-left relative group border-b md:border-b-0 md:border-r border-slate-200/60" 
                     x-data="{ 
                        open: false, 
                        selectedName: '{{ $categories->where('id', request('type'))->first()->name ?? 'Semua Tipe' }}',
                        selectedId: '{{ request('type') ?? '' }}' 
                     }">
                    <label class="flex items-center gap-2 text-[10px] font-black text-blue-600 uppercase tracking-widest mb-2 transition-colors">
                        <i class="fa-solid fa-bed"></i> Tipe Kamar
                    </label>
                    <div class="relative cursor-pointer" @click="open = !open" @click.away="open = false">
                        <div class="flex items-center justify-between">
                            <span class="font-bold text-sm text-slate-700 truncate mr-2" x-text="selectedName"></span>
                            <i class="fa-solid fa-chevron-down text-slate-300 text-xs transition-transform" :class="open ? 'rotate-180' : ''"></i>
                        </div>
                        <input type="hidden" name="type" :value="selectedId">

                        <div x-show="open" x-cloak x-transition 
                             class="absolute left-0 right-0 mt-4 bg-white/95 backdrop-blur-xl border border-slate-100 rounded-[1.5rem] shadow-2xl z-[100] p-2 text-left">
                            
                            <div @click="selectedName = 'Semua Tipe'; selectedId = ''; open = false" 
                                 class="p-3 text-xs font-bold text-slate-500 hover:bg-blue-50 hover:text-blue-600 rounded-xl transition cursor-pointer mb-1">
                                 Semua Tipe
                            </div>

                            <div class="max-h-60 overflow-y-auto custom-scrollbar pr-1">
                                @foreach($categories as $cat)
                                <div @click="selectedName = '{{ $cat->name }}'; selectedId = '{{ $cat->id }}'; open = false" 
                                     class="p-3 text-xs font-bold text-slate-700 hover:bg-blue-600 hover:text-white rounded-xl transition cursor-pointer mb-1">
                                     {{ $cat->name }}
                                </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>

                <div class="w-full md:w-1/4 px-8 py-3 text-left relative group" 
                     x-data="{ 
                        open: false, 
                        selected: '{{ request('capacity') ? request('capacity').' Orang' : 'Bebas' }}',
                        val: '{{ request('capacity') ?? '' }}' 
                     }">
                    <label class="flex items-center gap-2 text-[10px] font-black text-blue-600 uppercase tracking-widest mb-2 transition-colors">
                        <i class="fa-solid fa-user-group"></i> Kapasitas
                    </label>
                    <div class="relative cursor-pointer" @click="open = !open" @click.away="open = false">
                        <div class="flex items-center justify-between">
                            <span class="font-bold text-sm text-slate-700" x-text="selected"></span>
                            <i class="fa-solid fa-chevron-down text-slate-300 text-xs transition-transform" :class="open ? 'rotate-180' : ''"></i>
                        </div>
                        <input type="hidden" name="capacity" :value="val">

                        <div x-show="open" x-cloak x-transition 
                             class="absolute left-0 right-0 mt-4 bg-white/95 backdrop-blur-xl border border-slate-100 rounded-[1.5rem] shadow-2xl z-[100] p-2 text-left">
                            
                            <div @click="selected = 'Bebas'; val = ''; open = false" class="p-3 text-xs font-bold text-slate-500 hover:bg-blue-50 hover:text-blue-600 rounded-xl transition cursor-pointer">Bebas</div>
                            <div @click="selected = '1 Orang'; val = '1'; open = false" class="p-3 text-xs font-bold text-slate-700 hover:bg-blue-600 hover:text-white rounded-xl transition cursor-pointer">1 Orang</div>
                            <div @click="selected = '2 Orang'; val = '2'; open = false" class="p-3 text-xs font-bold text-slate-700 hover:bg-blue-600 hover:text-white rounded-xl transition cursor-pointer">2 Orang</div>
                            <div @click="selected = '4 Orang'; val = '4'; open = false" class="p-3 text-xs font-bold text-slate-700 hover:bg-blue-600 hover:text-white rounded-xl transition cursor-pointer">4 Orang</div>
                        </div>
                    </div>
                </div>

                <div class="w-full md:w-auto p-2">
                    <button type="submit" class="w-full md:w-16 h-16 bg-gradient-to-br from-blue-600 to-blue-800 text-white rounded-2xl md:rounded-full hover:shadow-2xl hover:shadow-blue-500/40 transition-all flex items-center justify-center group active:scale-90">
                        <i class="fa-solid fa-magnifying-glass text-xl group-hover:scale-110 transition-transform"></i>
                    </button>
                </div>
            </form>
        </div>
    </div>
</header>

<style>
    /* Agar scrollbar tetap minimalis dan cantik */
    .custom-scrollbar::-webkit-scrollbar {
        width: 5px;
    }
    .custom-scrollbar::-webkit-scrollbar-track {
        background: rgba(0,0,0,0.05);
        border-radius: 10px;
    }
    .custom-scrollbar::-webkit-scrollbar-thumb {
        background: #2563eb;
        border-radius: 10px;
    }
    [x-cloak] { display: none !important; }
</style>

    <section class="py-24 max-w-7xl mx-auto px-6 relative">
        <div class="absolute -left-20 top-0 w-64 h-64 bg-blue-100 rounded-full blur-[100px] opacity-60"></div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-10">
            <div class="bg-white p-10 rounded-[2.5rem] shadow-xl shadow-slate-200/50 border border-slate-100 group hover:-translate-y-2 transition-all duration-500" data-aos="fade-up" data-aos-delay="100">
                <div class="w-16 h-16 bg-blue-50 rounded-2xl flex items-center justify-center text-blue-600 text-3xl mb-8 group-hover:bg-blue-600 group-hover:text-white transition-all shadow-inner">
                    <i class="fa-solid fa-fingerprint"></i>
                </div>
                <h4 class="font-extrabold text-xl mb-3">Privasi Tinggi</h4>
                <p class="text-slate-500 leading-relaxed text-sm">Keamanan data dan kenyamanan pribadi tamu adalah prioritas utama kami dengan standar internasional.</p>
            </div>
            <div class="bg-white p-10 rounded-[2.5rem] shadow-xl shadow-slate-200/50 border border-slate-100 group hover:-translate-y-2 transition-all duration-500" data-aos="fade-up" data-aos-delay="200">
                <div class="w-16 h-16 bg-emerald-50 rounded-2xl flex items-center justify-center text-emerald-600 text-3xl mb-8 group-hover:bg-emerald-600 group-hover:text-white transition-all shadow-inner">
                    <i class="fa-solid fa-concierge-bell"></i>
                </div>
                <h4 class="font-extrabold text-xl mb-3">Butler Service</h4>
                <p class="text-slate-500 leading-relaxed text-sm">Layanan asisten pribadi 24 jam yang siap membantu memenuhi segala kebutuhan spesifik Anda.</p>
            </div>
            <div class="bg-white p-10 rounded-[2.5rem] shadow-xl shadow-slate-200/50 border border-slate-100 group hover:-translate-y-2 transition-all duration-500" data-aos="fade-up" data-aos-delay="300">
                <div class="w-16 h-16 bg-orange-50 rounded-2xl flex items-center justify-center text-orange-600 text-3xl mb-8 group-hover:bg-orange-600 group-hover:text-white transition-all shadow-inner">
                    <i class="fa-solid fa-gem"></i>
                </div>
                <h4 class="font-extrabold text-xl mb-3">Eksklusivitas</h4>
                <p class="text-slate-500 leading-relaxed text-sm">Fasilitas bintang 5 dengan akses lounge premium dan pemandangan terbaik di setiap sudut.</p>
            </div>
        </div>
    </section>

    <section id="rooms" class="py-24 max-w-7xl mx-auto px-6">
        <div class="flex flex-col md:flex-row justify-between items-end mb-16 gap-6" data-aos="fade-right">
            <div>
                <span class="text-blue-600 font-black text-xs uppercase tracking-[0.4em] block mb-4">Curated Selection</span>
                <h2 class="text-4xl md:text-5xl font-black text-slate-900 leading-tight">Living The <br> <span class="text-gradient">Dream Suite</span></h2>
            </div>
            <p class="text-slate-400 max-w-xs font-medium italic">"Setiap sudut ruangan dirancang untuk memanjakan indera Anda."</p>
        </div>

      <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-10">
    @foreach($roomTypes as $room)
    <div class="hover-card bg-white rounded-[2.5rem] border border-slate-100 overflow-hidden flex flex-col group" data-aos="fade-up">
        <div class="relative h-72 overflow-hidden">
            @if($room->image)
                <img src="{{ asset('storage/' . $room->image) }}" class="w-full h-full object-cover group-hover:scale-110 transition duration-700">
            @else
                <img src="https://images.unsplash.com/photo-1611892440504-42a792e24d32?auto=format&fit=crop&w=800&q=80" class="w-full h-full object-cover group-hover:scale-110 transition duration-700">
            @endif
            
            <div class="absolute top-5 right-5 z-20">
                <span class="bg-white/90 backdrop-blur-md text-blue-700 px-4 py-1.5 rounded-full text-[10px] font-black uppercase tracking-widest shadow-xl border border-white">
                    {{ $room->location }}
                </span>
            </div>
        </div>

        <div class="p-10 flex-1 flex flex-col text-left">
            <h3 class="text-2xl font-black text-slate-800 mb-4 group-hover:text-blue-700 transition-colors">
                {{ $room->property_name }}
            </h3>
            <p class="text-slate-500 text-sm mb-8 leading-relaxed line-clamp-2">
                {{ $room->description }}
            </p>
            
            <div class="flex items-center gap-6 mb-8 border-t border-slate-100 pt-8 mt-auto">
                <div class="flex items-center text-slate-600 font-bold text-[10px] uppercase">
                    <i class="fa-solid fa-users text-blue-500 mr-2 text-sm"></i> {{ $room->capacity }} Guests
                </div>
                <div class="flex items-center text-slate-600 font-bold text-[10px] uppercase">
                    <i class="fa-solid fa-expand text-blue-500 mr-2 text-sm"></i> 45 m²
                </div>
            </div>

            <div class="flex justify-between items-center pt-2">
                <div class="flex flex-col">
                    <span class="text-[10px] font-bold text-slate-400 uppercase tracking-widest">Rate Starts From</span>
                    <span class="text-2xl font-black text-blue-700">Rp{{ number_format($room->price, 0, ',', '.') }}</span>
                </div>
                
                <a href="{{ route('rooms.show', $room->id) }}" 
                   class="w-14 h-14 bg-slate-900 text-white rounded-2xl flex items-center justify-center hover:bg-blue-600 hover:shadow-2xl hover:shadow-blue-500/40 transition-all active:scale-90">
                    <i class="fa-solid fa-arrow-right -rotate-45 text-xl"></i>
                </a>
            </div>
        </div>
    </div>
    @endforeach
</div>
    </section>

   <section id="restaurant" class="py-32 bg-slate-900 text-white relative overflow-hidden">
    <div class="absolute right-0 bottom-0 w-96 h-96 bg-blue-600/10 rounded-full blur-[120px] -z-0"></div>
    
    <div class="max-w-7xl mx-auto px-6 relative z-10">
        <div class="text-center mb-20" data-aos="fade-down">
            <span class="text-blue-400 font-black text-xs uppercase tracking-[0.5em] block mb-4">Epicurean Odyssey</span>
            <h2 class="text-4xl md:text-6xl font-black mb-6">Masterpiece On A Plate</h2>
            <p class="text-slate-400 max-w-2xl mx-auto text-sm leading-relaxed">Nikmati simfoni rasa yang diracik oleh Chef bintang Michelin kami menggunakan bahan-bahan organik segar pilihan.</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-10">
            @forelse($menus as $menu)
            <div class="group relative bg-white/5 border border-white/10 p-8 rounded-[2.5rem] hover:bg-white/10 transition-all duration-500 text-left" data-aos="zoom-in">
                <div class="w-24 h-24 bg-blue-600/20 rounded-3xl overflow-hidden mb-6 shadow-2xl">
                    @if($menu->foto_url)
                        <img src="{{ asset('storage/' . $menu->foto_url) }}" class="w-full h-full object-cover group-hover:scale-110 transition duration-500">
                    @else
                        <img src="https://images.unsplash.com/photo-1546069901-ba9599a7e63c?auto=format&fit=crop&w=400&q=80" class="w-full h-full object-cover">
                    @endif
                </div>
                <h4 class="font-bold text-xl mb-2">{{ $menu->name }}</h4>
                <p class="text-slate-400 text-xs mb-6 line-clamp-2 leading-relaxed">{{ $menu->description }}</p>
                <div class="text-xl font-black text-blue-400">Rp{{ number_format($menu->price, 0, ',', '.') }}</div>
            </div>
            @empty
                <div class="col-span-full text-center py-10">
                    <p class="text-slate-400">Saat ini belum ada menu yang tersedia.</p>
                </div>
            @endforelse
        </div>

        <div class="mt-16 text-center" data-aos="fade-up">
            <a href="{{ route('restaurant.index') }}" class="inline-flex items-center gap-2 bg-blue-600 hover:bg-blue-700 text-white px-10 py-4 rounded-full font-black transition shadow-lg shadow-blue-600/30 active:scale-95">
                <i class="fa-solid fa-cart-shopping"></i>
                Lihat Menu & Pesan Sekarang
            </a>
        </div>
    </div> 
</section>

    <footer class="bg-slate-950 pt-32 pb-12 text-white relative">
        <div class="max-w-7xl mx-auto px-6 text-center">
            <div class="w-20 h-20 bg-blue-600 rounded-[2.5rem] flex items-center justify-center text-3xl mx-auto mb-10 shadow-2xl shadow-blue-500/40">
                <i class="fa-solid fa-hotel"></i>
            </div>
            <div class="text-4xl font-black tracking-tighter mb-4">
                Sandd<span class="text-blue-500">Book</span>
            </div>
            <p class="text-slate-500 text-xs font-bold uppercase tracking-[0.8em] mb-16">Luxury Beyond Expectations</p>
            
            <div class="flex justify-center space-x-12 mb-20 text-slate-400">
                <a href="#" class="hover:text-blue-500 transition-all text-xl"><i class="fa-brands fa-instagram"></i></a>
                <a href="#" class="hover:text-blue-500 transition-all text-xl"><i class="fa-brands fa-facebook"></i></a>
                <a href="#" class="hover:text-blue-500 transition-all text-xl"><i class="fa-brands fa-x-twitter"></i></a>
            </div>
            
            <div class="h-px bg-white/5 w-full mb-10"></div>
            <p class="text-slate-600 text-[10px] font-bold uppercase tracking-[0.4em]">© 2026 SanddBook Luxury Resorts. ALL RIGHTS RESERVED.</p>
        </div>
    </footer>

    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
        AOS.init({
            once: true,
            offset: 100
        });
    </script>
    @if(request()->get('status') == 'success_order')
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        Swal.fire({
            title: 'Pembayaran Berhasil!',
            text: 'Struk pesanan telah dikirim ke email Anda. Silakan tunggu pesanan diantar.',
            icon: 'success',
            confirmButtonText: 'OKE',
            confirmButtonColor: '#0f172a'
        });
    </script>
    @endif
</body>
</html>