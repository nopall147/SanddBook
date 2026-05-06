@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-slate-950 text-white pb-20">
    <div class="max-w-7xl mx-auto px-6 pt-20">
        <!-- Header Section -->
        <div class="text-center mb-16">
            <h2 class="text-5xl font-black mb-4 text-gradient">Pilih Restoran & Dining</h2>
            <p class="text-slate-400 text-lg">Nikmati hidangan eksklusif dari cabang hotel terbaik kami.</p>
        </div>

        <!-- Grid Restoran Berdasarkan Tabel Hotels -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            @foreach($properties as $hotel)
            {{-- Kita menggunakan $hotel->name karena data diambil dari tabel hotels --}}
            <a href="{{ route('restaurant.show', $hotel->name) }}" 
               class="group relative bg-white/5 border border-white/10 p-10 rounded-[3.5rem] overflow-hidden transition-all hover:bg-blue-600/10 hover:border-blue-500/50 hover:-translate-y-2 shadow-2xl">
                
                <!-- Efek Cahaya Dekoratif -->
                <div class="absolute -top-10 -right-10 w-32 h-32 bg-blue-600/10 rounded-full blur-3xl group-hover:bg-blue-600/30 transition-all"></div>
                
                <div class="relative z-10 text-center">
                    <!-- Icon Box -->
                    <div class="w-20 h-20 bg-blue-600 text-white rounded-[2rem] flex items-center justify-center mx-auto mb-8 shadow-xl shadow-blue-600/20 rotate-3 group-hover:rotate-0 transition-transform">
                        <i class="fa-solid fa-utensils text-3xl"></i>
                    </div>

                    <!-- Nama Hotel dari Tabel Hotels -->
                    <h3 class="text-2xl font-black mb-2 tracking-tight">{{ $hotel->name }}</h3>
                    
                    <p class="text-slate-500 text-sm mb-8 font-medium">Fine Dining & Authentic Cuisine</p>
                    
                    <!-- Arrow Button Link -->
                    <div class="inline-flex items-center justify-center w-12 h-12 rounded-full border border-white/10 group-hover:bg-blue-600 group-hover:border-blue-600 transition-all">
                        <i class="fa-solid fa-arrow-right"></i>
                    </div>
                </div>
            </a>
            @endforeach
        </div>

        @if($properties->isEmpty())
            <div class="text-center py-20 opacity-30 italic font-black uppercase tracking-widest text-sm">
                Belum ada data hotel tersedia.
            </div>
        @endif
    </div>
</div>

<style>
    .text-gradient {
        background: linear-gradient(to right, #ffffff, #3b82f6);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
    }
</style>
@endsection