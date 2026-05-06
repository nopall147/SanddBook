@extends('layouts.admin')

@section('content')
<main class="max-w-3xl mx-auto p-10">
    <div class="mb-8 text-center">
        <h1 class="text-3xl font-black text-slate-800">Tambah Menu Baru</h1>
        <p class="text-slate-500">Isi detail menu untuk tampil di halaman restoran.</p>
    </div>

    <div class="bg-white p-10 rounded-[2rem] shadow-sm border border-slate-100">
        <form action="{{ route('admin.restaurant.create') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
            @csrf
            
            <!-- Input Foto -->
            <div>
                <label class="block text-[10px] font-black text-slate-400 uppercase mb-2">Foto Menu</label>
                <input type="file" name="foto_url" class="w-full p-4 bg-slate-50 border border-slate-100 rounded-2xl" required>
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-[10px] font-black text-slate-400 uppercase mb-2">Nama Menu</label>
                    <input type="text" name="name" class="w-full p-4 bg-slate-50 border border-slate-100 rounded-2xl outline-none" required>
                </div>
                <div>
                    <label class="block text-[10px] font-black text-slate-400 uppercase mb-2">Harga (Rp)</label>
                    <input type="number" name="price" class="w-full p-4 bg-slate-50 border border-slate-100 rounded-2xl outline-none" required>
                </div>
            </div>

            <!-- Input Pilih Hotel (Restoran) -->
            <div>
                <label class="block text-[10px] font-black text-slate-400 uppercase mb-2">Pilih Restoran (Hotel)</label>
                <select name="restaurant_name" class="w-full p-4 bg-slate-50 border border-slate-100 rounded-2xl outline-none appearance-none" required>
                    <option value="" disabled selected>Pilih Hotel Cabang</option>
                    @foreach($hotels as $hotel)
                        <option value="{{ $hotel->name }}">{{ $hotel->name }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block text-[10px] font-black text-slate-400 uppercase mb-2">Deskripsi</label>
                <textarea name="description" rows="4" class="w-full p-4 bg-slate-50 border border-slate-100 rounded-2xl outline-none" required></textarea>
            </div>

            <div class="flex gap-4 pt-4">
                <a href="{{ route('admin.restaurant') }}" class="flex-1 text-center py-4 rounded-2xl font-bold text-slate-500 hover:bg-slate-100 transition">Batal</a>
                <button type="submit" class="flex-[2] bg-orange-600 text-white font-bold py-4 rounded-2xl hover:bg-orange-700 transition active:scale-95">Simpan Menu</button>
            </div>
        </form>
    </div>
</main>
@endsection