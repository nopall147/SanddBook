@extends('layouts.admin')

@section('content')
<div class="p-8">
    <div class="flex justify-between items-center mb-10">
        <div>
            <h2 class="text-3xl font-black text-slate-800 tracking-tighter">Kelola Akun Manager</h2>
            <p class="text-slate-500 text-sm font-medium">Daftarkan dan kelola akses manajer untuk setiap unit hotel.</p>
        </div>
        
        <button onclick="document.getElementById('modalManager').classList.remove('hidden')" class="bg-blue-600 hover:bg-blue-700 text-white px-8 py-4 rounded-2xl font-bold transition shadow-xl shadow-blue-600/20 active:scale-95 flex items-center gap-3">
            <i class="fa-solid fa-user-plus text-lg"></i> Tambah Manager
        </button>
    </div>

    @if(session('success'))
        <div class="bg-emerald-100 text-emerald-700 p-5 rounded-[1.5rem] mb-6 font-bold border border-emerald-200 flex items-center gap-3">
            <i class="fa-solid fa-circle-check text-xl"></i>
            {{ session('success') }}
        </div>
    @endif

    <div class="bg-white rounded-[2.5rem] shadow-sm border border-slate-100 overflow-hidden">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-slate-50 border-b border-slate-100 text-slate-400">
                    <th class="p-8 text-[10px] font-black uppercase tracking-[0.2em]">Nama Manager</th>
                    <th class="p-8 text-[10px] font-black uppercase tracking-[0.2em]">Email</th>
                    <th class="p-8 text-[10px] font-black uppercase tracking-[0.2em]">Penempatan Hotel</th>
                    <th class="p-8 text-[10px] font-black uppercase tracking-[0.2em] text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-50">
                @forelse($managers as $manager)
                <tr class="hover:bg-slate-50/50 transition-colors group">
                    <td class="p-8 font-black text-slate-800">{{ $manager->name }}</td>
                    <td class="p-8 text-slate-500 font-medium">{{ $manager->email }}</td>
                    <td class="p-8">
                        <span class="bg-blue-50 text-blue-600 px-4 py-2 rounded-full text-[10px] font-black uppercase tracking-widest border border-blue-100">
                            {{ $manager->hotel->name ?? 'Belum Ditentukan' }}
                        </span>
                    </td>
                    <td class="p-8 text-right">
                        <button class="text-slate-300 hover:text-red-500 transition-colors">
                            <i class="fa-solid fa-trash-can"></i>
                        </button>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="4" class="p-20 text-center text-slate-300">
                        <p class="font-black uppercase tracking-widest text-xs">Belum ada akun manager</p>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<!-- MODAL TAMBAH MANAGER -->
<div id="modalManager" class="fixed inset-0 bg-slate-900/60 backdrop-blur-md z-[100] hidden flex items-center justify-center p-6">
    <div class="bg-white w-full max-w-xl rounded-[3.5rem] shadow-2xl p-12 relative">
        <button onclick="document.getElementById('modalManager').classList.add('hidden')" class="absolute top-10 right-10 text-slate-300 hover:text-slate-800">
            <i class="fa-solid fa-xmark text-3xl"></i>
        </button>

        <h3 class="text-3xl font-black text-slate-800 mb-2 tracking-tighter">Daftarkan Manager</h3>
        <p class="text-slate-400 text-sm mb-10 font-medium">Buat kredensial login untuk pengelola hotel baru.</p>

        <form action="{{ route('admin.storeManager') }}" method="POST" class="space-y-6">
            @csrf
            <div>
                <label class="block text-[10px] font-black uppercase text-slate-400 mb-2 tracking-[0.2em]">Nama Lengkap</label>
                <input type="text" name="name" required class="w-full p-4 rounded-2xl bg-slate-50 border-2 border-transparent focus:border-blue-500 outline-none font-bold">
            </div>
            <div>
                <label class="block text-[10px] font-black uppercase text-slate-400 mb-2 tracking-[0.2em]">Alamat Email</label>
                <input type="email" name="email" required class="w-full p-4 rounded-2xl bg-slate-50 border-2 border-transparent focus:border-blue-500 outline-none font-bold">
            </div>
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-[10px] font-black uppercase text-slate-400 mb-2 tracking-[0.2em]">Password</label>
                    <input type="password" name="password" required class="w-full p-4 rounded-2xl bg-slate-50 border-2 border-transparent focus:border-blue-500 outline-none font-bold">
                </div>
                <div>
                    <label class="block text-[10px] font-black uppercase text-slate-400 mb-2 tracking-[0.2em]">Pilih Hotel</label>
                    <select name="hotel_id" required class="w-full p-4 rounded-2xl bg-slate-50 border-2 border-transparent focus:border-blue-500 outline-none font-bold">
                        @foreach($hotels as $hotel)
                            <option value="{{ $hotel->id }}">{{ $hotel->name }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <button type="submit" class="w-full bg-slate-900 text-white py-5 rounded-[1.5rem] font-black hover:bg-blue-700 transition-all uppercase tracking-[0.2em] text-xs mt-4">
                Simpan Akun Manager
            </button>
        </form>
    </div>
</div>
@endsection