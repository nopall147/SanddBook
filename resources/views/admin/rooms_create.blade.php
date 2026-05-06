@extends('layouts.admin')

@section('content')
<main class="max-w-4xl mx-auto p-10">
    <div class="mb-8">
        <h1 class="text-3xl font-black text-slate-800 tracking-tighter">Tambah Kamar Baru</h1>
        <p class="text-slate-500 text-sm font-medium">Masukkan detail tipe kamar untuk properti hotel Anda.</p>
    </div>

    <div class="bg-white p-10 rounded-[2rem] shadow-sm border border-slate-100">
        @if ($errors->any())
            <div class="p-4 mb-6 text-xs text-red-800 rounded-2xl bg-red-50 border border-red-100 font-bold">
                <ul class="list-disc pl-4"> 
                    @foreach ($errors->all() as $error) 
                        <li>{{ $error }}</li> 
                    @endforeach 
                </ul>
            </div>
        @endif

        <form action="{{ route('admin.rooms.store') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
            @csrf
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                {{-- Bagian Upload Foto --}}
                <div x-data="{ photoPreview: null }">
                    <label class="block text-[10px] font-black text-slate-400 uppercase mb-2 tracking-widest">Foto Kamar</label>
                    <div class="relative w-full h-full min-h-[320px] bg-slate-50 border-2 border-dashed border-slate-200 rounded-[2rem] flex items-center justify-center overflow-hidden group hover:border-blue-400 transition-colors">
                        <template x-if="photoPreview">
                            <img :src="photoPreview" class="w-full h-full object-cover">
                        </template>
                        <template x-if="!photoPreview">
                            <div class="text-center text-slate-400 group-hover:text-blue-500 transition-colors p-6">
                                <i class="fa-solid fa-cloud-arrow-up text-3xl mb-2"></i>
                                <p class="text-[10px] font-black uppercase tracking-widest">KLIK UNTUK UPLOAD</p>
                            </div>
                        </template>
                        <input type="file" name="image" class="absolute inset-0 opacity-0 cursor-pointer" 
                               @change="const file = $event.target.files[0]; if (file) { const reader = new FileReader(); reader.onload = (e) => { photoPreview = e.target.result; }; reader.readAsDataURL(file); }">
                    </div>
                </div>

                {{-- Bagian Input Identitas (Hotel & Tipe) --}}
                <div class="space-y-4">
                    <!-- 1. Pilih Hotel -->
                    <div>
                        <label class="block text-[10px] font-black text-slate-400 uppercase mb-2 tracking-widest">Pilih Hotel</label>
                        <select name="hotel_id" class="w-full p-4 bg-slate-50 border border-slate-100 rounded-2xl outline-none focus:ring-2 focus:ring-blue-500 font-bold transition" required>
                            <option value="">-- Pilih Hotel --</option>
                            @foreach($hotels as $hotel)
                                <option value="{{ $hotel->id }}">{{ $hotel->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <!-- 2. Kategori -->
                    <div>
                        <label class="block text-[10px] font-black text-slate-400 uppercase mb-2 tracking-widest">Kategori</label>
                        <select name="category_id" class="w-full p-4 bg-slate-50 border border-slate-100 rounded-2xl outline-none focus:ring-2 focus:ring-blue-500 font-bold transition" required>
                            <option value="">-- Pilih Kategori --</option>
                            @foreach($categories as $cat) 
                                <option value="{{ $cat->id }}">{{ $cat->name }}</option> 
                            @endforeach
                        </select>
                    </div>
                    
                    <!-- 3. Nama Tipe Kamar -->
                    <div>
                        <label class="block text-[10px] font-black text-slate-400 uppercase mb-2 tracking-widest">Nama Tipe Kamar</label>
                        <input type="text" name="property_name" class="w-full p-4 bg-slate-50 border border-slate-100 rounded-2xl outline-none focus:ring-2 focus:ring-blue-500 font-bold transition" placeholder="Contoh: Deluxe Suite" required>
                    </div>

                    <!-- 4. Lokasi -->
                    <div>
                        <label class="block text-[10px] font-black text-slate-400 uppercase mb-2 tracking-widest">Lokasi</label>
                        <input type="text" name="location" class="w-full p-4 bg-slate-50 border border-slate-100 rounded-2xl outline-none focus:ring-2 focus:ring-blue-500 font-bold transition" placeholder="Contoh: Jakarta Pusat" required>
                    </div>
                </div>
            </div>

            {{-- Bagian Harga & Kapasitas --}}
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <div>
                    <label class="block text-[10px] font-black text-slate-400 uppercase mb-2 tracking-widest">Harga Kamar</label>
                    <div class="relative">
                        <span class="absolute left-4 top-1/2 -translate-y-1/2 font-bold text-slate-400">Rp</span>
                        <input type="number" name="price" class="w-full p-4 pl-12 bg-slate-50 border border-slate-100 rounded-2xl outline-none focus:ring-2 focus:ring-blue-500 font-black text-xl" placeholder="500000" required>
                    </div>
                </div>
                {{-- KOLOM BARU: HARGA SARAPAN --}}
                <div>
                    <label class="block text-[10px] font-black text-slate-400 uppercase mb-2 tracking-widest">Harga Sarapan</label>
                    <div class="relative">
                        <span class="absolute left-4 top-1/2 -translate-y-1/2 font-bold text-slate-400">Rp</span>
                        <input type="number" name="price_breakfast" class="w-full p-4 pl-12 bg-slate-50 border border-slate-100 rounded-2xl outline-none focus:ring-2 focus:ring-orange-500 font-black text-xl" placeholder="50000" required>
                    </div>
                </div>
                <div>
                    <label class="block text-[10px] font-black text-slate-400 uppercase mb-2 tracking-widest">Maksimal Tamu</label>
                    <div class="relative">
                        <input type="number" name="capacity" class="w-full p-4 bg-slate-50 border border-slate-100 rounded-2xl outline-none focus:ring-2 focus:ring-blue-500 font-black text-xl" placeholder="2" required>
                        <span class="absolute right-4 top-1/2 -translate-y-1/2 font-bold text-slate-400">Tamu</span>
                    </div>
                </div>
            </div>

            {{-- Bagian Deskripsi --}}
            <div>
                <label class="block text-[10px] font-black text-slate-400 uppercase mb-2 tracking-widest">Deskripsi Lengkap</label>
                <textarea name="description" rows="5" class="w-full p-4 bg-slate-50 border border-slate-100 rounded-2xl outline-none focus:ring-2 focus:ring-blue-500 font-medium leading-relaxed" placeholder="Tuliskan fasilitas, ukuran kamar, dan detail lainnya..." required></textarea>
            </div>

            {{-- Tombol Aksi --}}
            <div class="flex gap-4 pt-6 border-t border-slate-50">
                <a href="{{ route('admin.rooms') }}" class="flex-1 text-center py-5 rounded-2xl font-black text-[10px] uppercase tracking-[0.2em] text-slate-400 hover:bg-slate-50 transition border border-transparent hover:border-slate-100">Batal</a>
                <button type="submit" class="flex-[2] bg-slate-900 text-white font-black text-[10px] uppercase tracking-[0.2em] py-5 rounded-2xl hover:bg-blue-600 transition shadow-2xl shadow-blue-900/20 active:scale-[0.98]">
                    Simpan Kamar
                </button>
            </div>
        </form>
    </div>
</main>
@endsection