<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hasil Pencarian - drgHotel</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        .custom-shadow { shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.05), 0 4px 6px -2px rgba(0, 0, 0, 0.02); }
        .card-transition { transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1); }
        .card-transition:hover { transform: translateY(-4px); box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1); border-color: #3b82f6; }
        
        .hotel-gradient {
            background: linear-gradient(to right, #1d4ed8, #1e40af);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }
    </style>
</head>
<body class="bg-[#F8FAFC] font-sans text-slate-800 leading-relaxed">

    <nav class="bg-white/80 backdrop-blur-md shadow-sm sticky top-0 z-50 border-b border-slate-100">
        <div class="max-w-7xl mx-auto px-6 h-20 flex justify-between items-center">
            <div class="flex items-center gap-10">
                <a href="{{ route('home') }}" class="text-3xl font-black tracking-tighter text-blue-700">drg<span class="text-slate-900">HOTEL</span></a>
                
                <div class="hidden lg:flex items-center gap-4 bg-slate-50 border border-slate-100 px-5 py-2.5 rounded-2xl">
                    <div class="flex flex-col">
                        <span class="text-[10px] font-black text-slate-400 uppercase tracking-widest">Wilayah</span>
                        <span class="text-sm font-bold text-blue-700">{{ request('location') ?: 'Semua Kota' }}</span>
                    </div>
                    <div class="h-8 w-[1px] bg-slate-200"></div>
                    <div class="flex flex-col">
                        <span class="text-[10px] font-black text-slate-400 uppercase tracking-widest">Kapasitas</span>
                        <span class="text-sm font-bold text-slate-700">{{ request('capacity') ?: '1' }} Tamu</span>
                    </div>
                </div>
            </div>
            
            <a href="{{ route('home') }}" class="bg-blue-50 text-blue-700 px-6 py-2.5 rounded-xl font-bold text-sm hover:bg-blue-100 transition-colors">
                <i class="fa-solid fa-magnifying-glass mr-2"></i> Ubah Pencarian
            </a>
        </div>
    </nav>

    <main class="max-w-7xl mx-auto px-6 py-10">
        <div class="flex flex-col lg:flex-row gap-10">
            
            <aside class="w-full lg:w-1/4 space-y-6">
                <div class="bg-white rounded-[2rem] shadow-sm overflow-hidden border border-slate-100 p-2">
                    <div class="h-32 rounded-[1.8rem] bg-blue-50 flex items-center justify-center relative overflow-hidden group">
                        <img src="https://api.maptiler.com/maps/basic-v2/static/-122.42,37.78,12/400x200.png?key=get_your_own_key" 
                             class="w-full h-full object-cover opacity-60 group-hover:scale-110 transition duration-700" alt="Map">
                        <div class="absolute inset-0 bg-blue-900/10"></div>
                        <button class="absolute bg-white text-blue-700 text-[10px] font-black px-5 py-2.5 rounded-full shadow-xl uppercase tracking-widest hover:bg-blue-700 hover:text-white transition-all">
                            Lihat di Peta
                        </button>
                    </div>
                </div>

                <div class="bg-white rounded-[2rem] shadow-sm p-8 border border-slate-100">
                    <div class="flex justify-between items-center mb-8">
                        <h3 class="font-black text-slate-900 uppercase tracking-widest text-xs">Filter Properti</h3>
                        <a href="{{ route('rooms.index') }}" class="text-blue-600 text-[10px] font-bold uppercase hover:underline">Reset</a>
                    </div>
                    
                    <form action="{{ route('rooms.index') }}" method="GET" class="space-y-10">
                        <input type="hidden" name="location" value="{{ request('location') }}">
                        <input type="hidden" name="capacity" value="{{ request('capacity') }}">

                        <div>
                            <p class="text-[10px] font-black text-slate-400 uppercase tracking-[0.2em] mb-6">Maksimal Harga</p>
                            <input type="range" name="max_price" min="100000" max="5000000" step="100000" 
                                   value="{{ request('max_price') ?: 2000000 }}" 
                                   class="w-full h-1.5 bg-blue-50 rounded-lg appearance-none cursor-pointer accent-blue-600"
                                   onchange="this.form.submit()">
                            <div class="mt-4 flex justify-between items-center">
                                <span class="text-[10px] font-bold text-slate-300">Min: 100rb</span>
                                <span class="bg-blue-50 text-blue-700 text-xs font-black px-3 py-1.5 rounded-lg border border-blue-100">
                                    Rp{{ number_format(request('max_price') ?: 2000000, 0, ',', '.') }}
                                </span>
                            </div>
                        </div>

                        <div>
                            <p class="text-[10px] font-black text-slate-400 uppercase tracking-[0.2em] mb-6">Fasilitas Utama</p>
                            <div class="space-y-4">
                                @foreach(['WiFi Gratis', 'Kolam Renang', 'Parkir Gratis', 'Sarapan'] as $fasilitas)
                                <label class="flex items-center gap-4 group cursor-pointer">
                                    <div class="relative flex items-center justify-center">
                                        <input type="checkbox" class="peer w-5 h-5 rounded-lg border-2 border-slate-200 checked:bg-blue-600 checked:border-blue-600 transition-all appearance-none">
                                        <i class="fa-solid fa-check absolute text-white text-[10px] opacity-0 peer-checked:opacity-100"></i>
                                    </div>
                                    <span class="text-sm font-semibold text-slate-500 group-hover:text-blue-600 transition">{{ $fasilitas }}</span>
                                </label>
                                @endforeach
                            </div>
                        </div>

                        <button type="submit" class="w-full bg-slate-900 text-white font-black text-[10px] py-4 rounded-2xl uppercase tracking-widest hover:bg-blue-700 transition shadow-xl shadow-slate-200">
                            Terapkan Filter
                        </button>
                    </form>
                </div>
            </aside>

            <section class="w-full lg:w-3/4 space-y-8">
                <div class="flex flex-col md:flex-row justify-between items-center gap-4 mb-2">
                    <h2 class="text-xl font-black text-slate-900">
                        <span class="text-blue-600">{{ $rooms->count() }}</span> Unit Tersedia
                    </h2>
                    <div class="flex items-center gap-2 bg-white px-4 py-2 rounded-xl border border-slate-100 shadow-sm">
                        <span class="text-[10px] font-bold text-slate-400 uppercase">Urutkan:</span>
                        <select class="text-xs font-black text-blue-700 border-none bg-transparent outline-none cursor-pointer">
                            <option>Harga Terendah</option>
                            <option>Rekomendasi</option>
                        </select>
                    </div>
                </div>

                @forelse($rooms as $type)
                <div class="card-transition bg-white rounded-[2.5rem] border border-slate-100 flex flex-col md:flex-row overflow-hidden relative p-3">
                    
                    <div class="md:w-72 h-64 md:h-auto rounded-[2rem] overflow-hidden relative">
                        <img src="{{ $type->image ? asset('storage/'.$type->image) : 'https://images.unsplash.com/photo-1566665797739-1674de7a421a?auto=format&fit=crop&w=800&q=80' }}" 
                             class="w-full h-full object-cover" alt="Room Photo">
                        
                        <div class="absolute bottom-4 left-4">
                            <span class="bg-slate-900/80 backdrop-blur text-white px-3 py-1.5 rounded-xl text-[9px] font-black uppercase tracking-widest flex items-center gap-2">
                                <i class="fa-solid fa-building text-blue-400"></i> {{ $type->hotel_name ?? 'NopallHotel Group' }}
                            </span>
                        </div>

                        <div class="absolute top-4 left-4">
                            <span class="bg-white/90 backdrop-blur px-3 py-1.5 rounded-full text-[10px] font-black text-blue-700 shadow-sm uppercase tracking-widest">
                                <i class="fa-solid fa-star text-yellow-400 mr-1"></i> Terpopuler
                            </span>
                        </div>
                    </div>

                    <div class="flex-1 p-8 flex flex-col justify-between">
                        <div>
                            <div class="flex justify-between items-start mb-1">
                                <div class="flex flex-col">
                                    <span class="text-[10px] font-black hotel-gradient uppercase tracking-[0.2em] mb-1">
                                        {{ $type->hotel_name ?? 'NopallHotel Group' }}
                                    </span>
                                    <h3 class="text-2xl font-black text-slate-900 leading-tight">
                                        {{ $type->property_name }}
                                    </h3>
                                </div>
                                <div class="bg-blue-50 text-blue-700 w-10 h-10 rounded-2xl flex items-center justify-center">
                                    <i class="fa-solid fa-heart-circle-check text-lg"></i>
                                </div>
                            </div>
                            
                            <p class="text-slate-400 text-xs font-medium mb-6 flex items-center">
                                <i class="fa-solid fa-location-dot text-red-500 mr-2"></i> Area Strategis • {{ $type->location }}
                            </p>

                            <div class="flex flex-wrap gap-3">
                                <div class="flex items-center gap-2 bg-slate-50 px-3 py-2 rounded-xl border border-slate-100">
                                    <i class="fa-solid fa-wifi text-blue-500 text-[10px]"></i>
                                    <span class="text-[10px] font-black text-slate-500 uppercase">WiFi</span>
                                </div>
                                <div class="flex items-center gap-2 bg-slate-50 px-3 py-2 rounded-xl border border-slate-100">
                                    <i class="fa-solid fa-user-group text-blue-500 text-[10px]"></i>
                                    <span class="text-[10px] font-black text-slate-500 uppercase">{{ $type->capacity }} Tamu</span>
                                </div>
                                <div class="flex items-center gap-2 bg-slate-50 px-3 py-2 rounded-xl border border-slate-100">
                                    <i class="fa-solid fa-mug-hot text-blue-500 text-[10px]"></i>
                                    <span class="text-[10px] font-black text-slate-500 uppercase">Sarapan</span>
                                </div>
                            </div>
                        </div>

                        <div class="mt-6 flex items-center gap-2">
                            <div class="flex -space-x-2">
                                <img src="https://i.pravatar.cc/100?u=1" class="w-6 h-6 rounded-full border-2 border-white shadow-sm">
                                <img src="https://i.pravatar.cc/100?u=2" class="w-6 h-6 rounded-full border-2 border-white shadow-sm">
                            </div>
                            <span class="text-[10px] font-bold text-slate-400 italic">"Paling bersih di {{ $type->hotel_name ?? 'Hotel kami' }}!"</span>
                        </div>
                    </div>

                    <div class="md:w-64 p-8 bg-slate-50/50 rounded-[2rem] flex flex-col justify-center items-end text-right border-l border-slate-100">
                        <div class="mb-8">
                            <p class="text-[10px] font-black text-slate-300 line-through uppercase mb-1">
                                Rp{{ number_format($type->price * 1.25, 0, ',', '.') }}
                            </p>
                            <p class="text-3xl font-black text-orange-500 tracking-tighter">
                                Rp{{ number_format($type->price, 0, ',', '.') }}
                            </p>
                            <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest mt-1">Per Malam</p>
                        </div>
                        <a href="{{ route('rooms.show', $type->id) }}" class="w-full bg-blue-700 hover:bg-blue-800 text-white text-center font-black text-[10px] py-4 rounded-[1.2rem] uppercase tracking-widest shadow-xl shadow-blue-100 transition-all active:scale-95">
                            Pilih Kamar
                        </a>
                    </div>
                </div>
                @empty
                <div class="bg-white p-24 rounded-[3rem] border-2 border-dashed border-slate-200 text-center">
                    <div class="w-20 h-20 bg-slate-50 rounded-full flex items-center justify-center mx-auto mb-6 text-slate-200">
                        <i class="fa-solid fa-bed text-4xl"></i>
                    </div>
                    <h3 class="text-xl font-black text-slate-800 mb-2">Kamar Tidak Ditemukan</h3>
                    <p class="text-slate-400 text-sm mb-8 font-medium">Coba sesuaikan budget atau ganti wilayah pencarian.</p>
                    <a href="{{ route('home') }}" class="inline-block bg-slate-900 text-white px-10 py-4 rounded-2xl text-[10px] font-black uppercase tracking-widest">Ubah Pencarian</a>
                </div>
                @endforelse
            </section>
        </div>
    </main>

</body>
</html>