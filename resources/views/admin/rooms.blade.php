@extends('layouts.admin')

@section('content')
<div class="p-8">
    <div class="flex justify-between items-center mb-10">
        <div>
            <h2 class="text-3xl font-black text-slate-800 tracking-tighter">Manajemen Unit Kamar</h2>
            <p class="text-slate-500 text-sm font-medium">Kelola nomor kamar spesifik untuk setiap jaringan hotel Anda.</p>
        </div>
        
        <div class="flex gap-4">
            @if(auth()->user()->role == 'manager')
                <a href="{{ route('admin.rooms') }}" class="bg-slate-100 hover:bg-slate-200 text-slate-600 px-6 py-4 rounded-2xl font-bold transition active:scale-95 flex items-center gap-3">
                    <i class="fa-solid fa-hotel"></i> Daftar Tipe
                </a>

                {{-- Tombol ini sekarang memanggil ID yang benar --}}
                <button type="button" onclick="openModal()" class="bg-blue-600 hover:bg-blue-700 text-white px-8 py-4 rounded-2xl font-bold transition shadow-xl shadow-blue-600/20 active:scale-95 flex items-center gap-3 border-none cursor-pointer">
                    <i class="fa-solid fa-plus text-lg"></i> Tambah Unit
                </button>
            @else
                <div class="bg-slate-200 text-slate-500 px-6 py-4 rounded-2xl font-bold flex items-center gap-3">
                    <i class="fa-solid fa-eye"></i> Mode Pratinjau (Read-Only)
                </div>
            @endif
        </div>
    </div>

    @if(session('success'))
        <div class="bg-emerald-100 text-emerald-700 p-5 rounded-[1.5rem] mb-6 font-bold border border-emerald-200 flex items-center gap-3 animate-fade-in">
            <i class="fa-solid fa-circle-check text-xl"></i>
            {{ session('success') }}
        </div>
    @endif

    <div class="bg-white rounded-[2.5rem] shadow-sm border border-slate-100 overflow-hidden">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-slate-50 border-b border-slate-100 text-slate-400">
                    <th class="p-8 text-[10px] font-black uppercase tracking-[0.2em]">Info Hotel</th>
                    <th class="p-8 text-[10px] font-black uppercase tracking-[0.2em]">Tipe Kamar</th>
                    <th class="p-8 text-[10px] font-black uppercase tracking-[0.2em]">Nomor Kamar</th>
                    <th class="p-8 text-[10px] font-black uppercase tracking-[0.2em]">Status</th>
                    <th class="p-8 text-[10px] font-black uppercase tracking-[0.2em] text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-50">
                @forelse($rooms as $unit)
                <tr class="hover:bg-slate-50/50 transition-colors group">
                    <td class="p-8">
                        <div class="flex items-center gap-3">
                            <div class="w-2 h-8 bg-blue-600 rounded-full"></div>
                            <span class="text-sm font-black text-slate-800 uppercase tracking-tighter">
                                {{-- Gunakan property_name jika di tabel hotel kolomnya itu --}}
                                {{ $unit->roomType->hotel->property_name ?? 'Hotel Tidak Terdaftar' }}
                            </span>
                        </div>
                    </td>
                    <td class="p-8">
                        <span class="font-bold text-slate-600 text-sm italic">
                            {{ $unit->roomType->property_name ?? 'N/A' }}
                        </span>
                    </td>
                    <td class="p-8">
                        <span class="bg-slate-900 text-white px-5 py-2 rounded-xl font-black text-xs tracking-widest shadow-lg shadow-slate-900/10">
                            #{{ $unit->room_number }}
                        </span>
                    </td>
                    <td class="p-8">
                        @php
                            $statusColors = [
                                'available' => 'bg-emerald-100 text-emerald-600 border-emerald-200',
                                'booked' => 'bg-blue-100 text-blue-600 border-blue-200',
                                'maintenance' => 'bg-orange-100 text-orange-600 border-orange-200'
                            ];
                            $color = $statusColors[$unit->status] ?? 'bg-slate-100 text-slate-600 border-slate-200';
                        @endphp
                        <span class="{{ $color }} px-4 py-2 rounded-full text-[10px] font-black uppercase tracking-widest border">
                            {{ ucfirst($unit->status) }}
                        </span>
                    </td>
                    <td class="p-8 text-right">
                        @if(auth()->user()->role == 'manager')
                            <form action="{{ route('admin.rooms.destroy', $unit->id) }}" method="POST" onsubmit="return confirm('Hapus unit kamar ini?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="w-12 h-12 flex items-center justify-center rounded-2xl bg-slate-50 text-slate-400 group-hover:bg-red-50 group-hover:text-red-500 transition-all border border-transparent group-hover:border-red-100 cursor-pointer">
                                    <i class="fa-solid fa-trash-can"></i>
                                </button>
                            </form>
                        @endif
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="p-32 text-center text-slate-300">
                        <i class="fa-solid fa-bed text-6xl mb-4 opacity-20"></i>
                        <p class="font-black uppercase tracking-[0.3em] text-xs">Belum ada unit terdaftar</p>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

{{-- MODAL AREA --}}
@if(auth()->user()->role == 'manager')
    {{-- 
         Pastikan di dalam file add_unit.blade.php, 
         elemen pembungkus utamanya memiliki id="modalTambah" 
    --}}
    @include('admin.add_unit')
@endif

<style>
    @keyframes scale-up { from { opacity: 0; transform: scale(0.95); } to { opacity: 1; transform: scale(1); } }
    .animate-scale-up { animation: scale-up 0.3s cubic-bezier(0.34, 1.56, 0.64, 1); }
    @keyframes fadeIn { from { opacity: 0; } to { opacity: 1; } }
    .animate-fade-in { animation: fadeIn 0.3s ease-out; }
</style>

<script>
    function openModal() {
        const m = document.getElementById('modalTambah');
        if(m) {
            m.classList.remove('hidden');
            m.classList.add('flex');
            // Tambahkan animasi jika perlu
            const content = m.querySelector('.bg-white');
            if(content) content.classList.add('animate-scale-up');
        }
    }
    
    function closeModal() {
        const m = document.getElementById('modalTambah');
        if(m) {
            m.classList.add('hidden');
            m.classList.remove('flex');
        }
    }

    // Menutup modal jika klik di luar area modal (overlay)
    window.onclick = function(event) {
        const m = document.getElementById('modalTambah');
        if (event.target == m) {
            closeModal();
        }
    }
</script>
@endsection