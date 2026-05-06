@extends('layouts.admin')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">

    <div class="flex justify-between items-end mb-8">
        <div class="flex items-center gap-4">
            <div class="bg-orange-500 p-4 rounded-2xl text-white shadow-lg shadow-orange-500/20">
                <i class="fa-solid fa-utensils text-2xl"></i>
            </div>
            <div>
                <h1 class="text-3xl font-black text-slate-800 tracking-tight">Manajemen Menu</h1>
                <p class="text-slate-500">Kelola hidangan dan harga restoran Anda.</p>
            </div>
        </div>

        {{-- PROTEKSI TOMBOL TAMBAH: Hanya untuk Manager --}}
        @if(auth()->user()->role == 'manager')
            <button type="button" onclick="document.getElementById('modalTambahMenu').classList.remove('hidden')" class="bg-orange-600 hover:bg-orange-700 text-white px-6 py-3 rounded-2xl font-bold shadow-lg shadow-orange-600/30 transition active:scale-95 flex items-center border-none cursor-pointer">
                <i class="fa-solid fa-plus mr-2"></i> Tambah Menu
            </button>
        @else
            <div class="bg-slate-100 text-slate-400 px-6 py-3 rounded-2xl font-bold flex items-center border border-slate-200 cursor-default">
                <i class="fa-solid fa-eye mr-2"></i> View Only
            </div>
        @endif
    </div>

    @if(session('success'))
        <div class="bg-green-100 text-green-700 p-4 rounded-2xl mb-6 font-bold flex items-center">
            <i class="fa-solid fa-circle-check mr-3"></i> {{ session('success') }}
        </div>
    @endif

    <div class="bg-white rounded-[2rem] shadow-sm overflow-hidden border border-slate-100">
        <table class="w-full text-left">
            <thead class="bg-slate-50 border-b border-slate-100">
                <tr>
                    <th class="p-6 text-xs font-black text-slate-400 uppercase tracking-widest">Menu</th>
                    {{-- Tambahkan kolom Lokasi/Restoran di tabel jika perlu --}}
                    <th class="p-6 text-xs font-black text-slate-400 uppercase tracking-widest">Restoran</th>
                    <th class="p-6 text-xs font-black text-slate-400 uppercase tracking-widest text-center">Harga</th>
                    <th class="p-6 text-xs font-black text-slate-400 uppercase tracking-widest text-center">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-50">
                @forelse($menus as $menu)
                <tr class="hover:bg-slate-50/80 transition">
                    <td class="p-6">
                        <div class="flex items-center gap-4">
                            <img src="{{ asset('storage/'.$menu->foto_url) }}" class="w-16 h-16 rounded-2xl object-cover border border-slate-200">
                            <div class="flex flex-col">
                                <span class="font-black text-slate-800">{{ $menu->name }}</span>
                                <span class="text-xs text-slate-400 line-clamp-1">{{ $menu->description }}</span>
                            </div>
                        </div>
                    </td>
                    <td class="p-6">
                        <span class="bg-slate-100 text-slate-600 px-3 py-1 rounded-lg text-xs font-bold">
                            {{ $menu->restaurant_name ?? 'N/A' }}
                        </span>
                    </td>
                    <td class="p-6 text-center font-black text-orange-600">Rp{{ number_format($menu->price, 0, ',', '.') }}</td>
                    <td class="p-6">
                        <div class="flex justify-center gap-2">
                            @if(auth()->user()->role == 'manager')
                                <form action="{{ route('admin.restaurant.destroy', $menu->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus menu ini?')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="w-10 h-10 bg-red-50 text-red-600 rounded-xl hover:bg-red-600 hover:text-white transition flex items-center justify-center border-none cursor-pointer">
                                        <i class="fa-solid fa-trash"></i>
                                    </button>
                                </form>
                            @else
                                <span class="text-slate-300 text-[10px] font-bold uppercase italic">No Access</span>
                            @endif
                        </div>
                    </td>
                </tr>
                @empty
                <tr><td colspan="4" class="p-10 text-center text-slate-400">Belum ada menu.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

{{-- MODAL TAMBAH MENU --}}
@if(auth()->user()->role == 'manager')
<div id="modalTambahMenu" class="hidden fixed inset-0 bg-slate-900/50 backdrop-blur-sm z-50 flex items-center justify-center p-4">
    <div class="bg-white rounded-[2rem] w-full max-w-lg overflow-hidden shadow-2xl">
        <div class="p-8 text-left">
            <h3 class="text-2xl font-black text-slate-800 mb-6">Tambah Menu Baru</h3>
            <form action="{{ route('admin.restaurant.create') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="space-y-4">
                    {{-- INPUT NAMA MENU --}}
                    <div>
                        <label class="block text-xs font-bold text-slate-400 uppercase tracking-widest mb-2">Nama Menu</label>
                        <input type="text" name="name" required class="w-full bg-slate-50 border-none rounded-xl p-4 focus:ring-2 focus:ring-orange-500 transition font-bold text-slate-700 outline-none">
                    </div>

                    <div class="grid grid-cols-2 gap-4">
                        {{-- INPUT HARGA --}}
                        <div>
                            <label class="block text-xs font-bold text-slate-400 uppercase tracking-widest mb-2">Harga</label>
                            <input type="number" name="price" required class="w-full bg-slate-50 border-none rounded-xl p-4 focus:ring-2 focus:ring-orange-500 transition font-bold text-slate-700 outline-none">
                        </div>
                        
                        {{-- TAMBAHKAN INPUT INI: PILIH HOTEL/RESTORAN --}}
                        <div>
                            <label class="block text-xs font-bold text-slate-400 uppercase tracking-widest mb-2 text-left">Pilih Restoran</label>
                            <select name="restaurant_name" required class="w-full bg-slate-50 border-none rounded-xl p-4 focus:ring-2 focus:ring-orange-500 transition font-bold text-slate-700 outline-none appearance-none">
                                <option value="" disabled selected>Pilih Hotel...</option>
                                @foreach($hotels as $hotel)
                                    <option value="{{ $hotel->name }}">{{ $hotel->name }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    {{-- INPUT DESKRIPSI --}}
                    <div>
                        <label class="block text-xs font-bold text-slate-400 uppercase tracking-widest mb-2 text-left">Deskripsi</label>
                        <textarea name="description" required class="w-full bg-slate-50 border-none rounded-xl p-4 focus:ring-2 focus:ring-orange-500 transition h-24 font-medium text-slate-600 outline-none"></textarea>
                    </div>

                    {{-- INPUT FOTO --}}
                    <div>
                        <label class="block text-xs font-bold text-slate-400 uppercase tracking-widest mb-2 text-left">Foto Menu</label>
                        <input type="file" name="foto_url" required class="w-full text-sm text-slate-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-orange-50 file:text-orange-700 hover:file:bg-orange-100">
                    </div>
                </div>

                <div class="flex gap-3 mt-8">
                    <button type="button" onclick="document.getElementById('modalTambahMenu').classList.add('hidden')" class="flex-1 bg-slate-100 text-slate-600 font-bold py-4 rounded-2xl hover:bg-slate-200 transition">Batal</button>
                    <button type="submit" class="flex-1 bg-orange-600 text-white font-bold py-4 rounded-2xl shadow-lg shadow-orange-600/30 hover:bg-orange-700 transition active:scale-95">Simpan Menu</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endif

@endsection