@extends('layouts.admin')

@section('content')
<main class="flex-1 p-10">
    <header class="flex justify-between items-center mb-10">
        <div>
            <h1 class="text-3xl font-black text-slate-800 tracking-tighter">Dashboard Statistik</h1>
            <p class="text-slate-500 font-medium">Selamat datang kembali, {{ Auth::user()->name }}</p>
        </div>
        <div class="flex items-center gap-3 bg-white p-2 pr-6 rounded-full shadow-sm border border-slate-100">
            <div class="w-12 h-12 bg-blue-600 rounded-full flex items-center justify-center text-white font-bold shadow-lg shadow-blue-200">
                {{ substr(Auth::user()->name, 0, 1) }}
            </div>
            <div class="flex flex-col">
                <span class="font-bold text-slate-800 leading-none">{{ Auth::user()->name }}</span>
                <span class="text-[10px] uppercase tracking-widest font-black text-blue-500">{{ Auth::user()->role }}</span>
            </div>
        </div>
    </header>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
        
        {{-- KARTU STATISTIK KHUSUS SUPER ADMIN --}}
        @if(Auth::user()->role == 'admin')
            <div class="bg-white p-8 rounded-[2.5rem] shadow-sm border border-slate-100 transition hover:shadow-xl hover:shadow-blue-500/5 group">
                <div class="w-16 h-16 bg-blue-50 rounded-2xl flex items-center justify-center mb-6 group-hover:bg-blue-600 transition-colors">
                    <i class="fa-solid fa-user-tie text-3xl text-blue-500 group-hover:text-white"></i>
                </div>
                <h3 class="text-slate-400 font-bold uppercase text-xs tracking-widest">Total Akun Manager</h3>
                <p class="text-5xl font-black text-slate-800 mt-2">{{ $countManagers }}</p>
            </div>

            <div class="bg-white p-8 rounded-[2.5rem] shadow-sm border border-slate-100 transition hover:shadow-xl hover:shadow-indigo-500/5 group">
                <div class="w-16 h-16 bg-indigo-50 rounded-2xl flex items-center justify-center mb-6 group-hover:bg-indigo-600 transition-colors">
                    <i class="fa-solid fa-users text-3xl text-indigo-500 group-hover:text-white"></i>
                </div>
                <h3 class="text-slate-400 font-bold uppercase text-xs tracking-widest">Total Akun Client</h3>
                <p class="text-5xl font-black text-slate-800 mt-2">{{ $countClients }}</p>
            </div>
        @endif

        {{-- KARTU STATISTIK KHUSUS MANAGER --}}
        @if(Auth::user()->role == 'manager')
            <div class="bg-white p-8 rounded-[2.5rem] shadow-sm border border-slate-100 group">
                <div class="w-16 h-16 bg-blue-50 rounded-2xl flex items-center justify-center mb-6">
                    <i class="fa-solid fa-bed text-3xl text-blue-500"></i>
                </div>
                <h3 class="text-slate-400 font-bold uppercase text-xs tracking-widest">Tipe Kamar Saya</h3>
                <p class="text-5xl font-black text-slate-800 mt-2">{{ $countRoomTypes }}</p>
            </div>

            <div class="bg-white p-8 rounded-[2.5rem] shadow-sm border border-slate-100 group">
                <div class="w-16 h-16 bg-emerald-50 rounded-2xl flex items-center justify-center mb-6">
                    <i class="fa-solid fa-clipboard-list text-3xl text-emerald-500"></i>
                </div>
                <h3 class="text-slate-400 font-bold uppercase text-xs tracking-widest">Total Pesanan</h3>
                <p class="text-5xl font-black text-slate-800 mt-2">{{ $countOrders }}</p>
            </div>
            
            <div class="bg-white p-8 rounded-[2.5rem] shadow-sm border border-slate-100 group">
                <div class="w-16 h-16 bg-orange-50 rounded-2xl flex items-center justify-center mb-6">
                    <i class="fa-solid fa-door-open text-3xl text-orange-500"></i>
                </div>
                <h3 class="text-slate-400 font-bold uppercase text-xs tracking-widest">Total Unit Kamar</h3>
                <p class="text-5xl font-black text-slate-800 mt-2">{{ $countRooms }}</p>
            </div>
        @endif

    </div>
</main>
@endsection