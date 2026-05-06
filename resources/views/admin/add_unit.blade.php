{{-- resources/views/admin/modals/add_unit.blade.php --}}
<div id="modalTambah" class="fixed inset-0 bg-slate-900/60 backdrop-blur-md z-[100] hidden items-center justify-center p-6">
    <div class="bg-white w-full max-w-xl rounded-[3.5rem] shadow-2xl p-12 relative animate-scale-up">
        <button onclick="closeModal()" class="absolute top-10 right-10 text-slate-300 hover:text-slate-800 transition-colors">
            <i class="fa-solid fa-xmark text-3xl"></i>
        </button>

        <h3 class="text-3xl font-black text-slate-800 mb-2 tracking-tighter">Tambah Unit Baru</h3>
        <p class="text-slate-400 text-sm mb-10 font-medium">Hubungkan nomor unit fisik dengan tipe properti hotel.</p>

        <form action="{{ route('admin.storeRoomUnit') }}" method="POST" class="space-y-8">
            @csrf
            <div>
                <label class="block text-[10px] font-black uppercase text-slate-400 mb-3 tracking-[0.2em]">Pilih Properti Hotel & Tipe</label>
                <select name="room_type_id" required class="w-full p-5 rounded-[1.5rem] bg-slate-50 border-2 border-transparent focus:border-blue-500 focus:bg-white outline-none font-bold text-slate-700 transition-all cursor-pointer">
                    <option value="" disabled selected>-- Pilih Tipe Kamar --</option>
                    @foreach($roomTypes as $type)
                        <option value="{{ $type->id }}">
                            {{ strtoupper($type->hotel->name ?? 'Hotel') }} — {{ $type->property_name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="grid grid-cols-2 gap-6">
                <div>
                    <label class="block text-[10px] font-black uppercase text-slate-400 mb-3 tracking-[0.2em]">Nomor Kamar</label>
                    <input type="text" name="room_number" required class="w-full p-5 rounded-[1.5rem] bg-slate-50 border-2 border-transparent focus:border-blue-500 focus:bg-white outline-none font-black text-2xl tracking-widest transition-all" placeholder="101">
                </div>
                <div>
                    <label class="block text-[10px] font-black uppercase text-slate-400 mb-3 tracking-[0.2em]">Kondisi Unit</label>
                    <select name="status" class="w-full p-5 rounded-[1.5rem] bg-slate-50 border-2 border-transparent focus:border-blue-500 focus:bg-white outline-none font-bold text-slate-700 transition-all">
                        <option value="available">Tersedia (Ready)</option>
                        <option value="booked">Terisi (Booked)</option>
                        <option value="maintenance">Maintenance</option>
                    </select>
                </div>
            </div>

            <button type="submit" class="w-full bg-slate-900 text-white py-6 rounded-[1.8rem] font-black shadow-2xl shadow-slate-900/20 hover:bg-blue-700 transition-all active:scale-[0.98] uppercase tracking-[0.3em] text-xs mt-4">
                Konfirmasi & Simpan Unit
            </button>
        </form>
    </div>
</div>