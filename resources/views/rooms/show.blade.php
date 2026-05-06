<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $room->property_name }} - drgHotel Luxury</title>
    
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
    
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
        .glass-panel { background: rgba(255, 255, 255, 0.9); backdrop-filter: blur(20px); border: 1px solid rgba(255, 255, 255, 0.5); }
    </style>
</head>
<body class="bg-slate-50 text-slate-800 antialiased">

<main class="py-10 max-w-7xl mx-auto px-6" x-data="calendarComponent({{ json_encode($bookedDates ?? []) }})">
    
    <!-- Blok Notifikasi Error (TAMBAHKAN INI) -->
    @if ($errors->any())
        <div class="mb-8 p-4 bg-red-100 border-l-4 border-red-500 text-red-700 rounded-xl shadow-sm">
            <p class="font-bold mb-2"><i class="fa-solid fa-triangle-exclamation"></i> Terjadi kesalahan:</p>
            <ul class="list-disc pl-5 text-sm">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="mb-12">
        <a href="{{ route('home') }}" class="text-blue-600 font-bold hover:underline mb-6 inline-block"><i class="fa-solid fa-arrow-left mr-2"></i> Kembali ke Beranda</a>
        <!-- ... (Bagian Gallery Foto Tetap Sama) ... -->
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-12">
        
        <div class="lg:col-span-2 space-y-10">
            <!-- Deskripsi Kamar -->
            <div class="glass-panel p-10 rounded-[2.5rem] shadow-xl">
                <h1 class="text-5xl font-black text-slate-900 mb-6">{{ $room->property_name }}</h1>
                <p class="text-slate-600 italic text-lg leading-relaxed border-l-4 border-blue-500 pl-6">"{{ $room->description }}"</p>
            </div>

            <!-- Kalender -->
            <div class="glass-panel p-8 rounded-[2.5rem]">
                <h3 class="text-xl font-black mb-6"><i class="fa-solid fa-calendar-days text-blue-600 mr-2"></i> Pilih Rentang Tanggal</h3>
                <div class="flex justify-between items-center mb-4">
                    <h4 class="font-bold text-slate-700" x-text="currentMonthName"></h4>
                    <div class="flex gap-2">
                        <button type="button" @click="prevMonth" class="px-4 py-2 bg-slate-100 rounded-xl hover:bg-blue-600 hover:text-white transition"><i class="fa-solid fa-chevron-left"></i></button>
                        <button type="button" @click="nextMonth" class="px-4 py-2 bg-slate-100 rounded-xl hover:bg-blue-600 hover:text-white transition"><i class="fa-solid fa-chevron-right"></i></button>
                    </div>
                </div>
                <div class="grid grid-cols-7 gap-2 text-center text-xs font-bold text-slate-400 mb-2">
                    <div>Min</div><div>Sen</div><div>Sel</div><div>Rab</div><div>Kam</div><div>Jum</div><div>Sab</div>
                </div>
                <div class="grid grid-cols-7 gap-2">
                    <template x-for="day in calendarDays">
                        <button type="button" 
                            :disabled="day.date === null || isBooked(day.date) || isPast(day.date)" 
                            @click="selectDate(day.date)"
                            :class="{
                                'bg-slate-100 text-slate-300 cursor-not-allowed': day.date !== null && (isBooked(day.date) || isPast(day.date)), 
                                'bg-blue-600 text-white shadow-lg shadow-blue-200': isSelected(day.date), 
                                'bg-blue-50 text-blue-600 hover:bg-blue-100': !isSelected(day.date) && day.date !== null && !isBooked(day.date) && !isPast(day.date),
                                'invisible': day.date === null
                            }"
                            class="py-3 rounded-xl font-bold transition">
                            <span x-text="day.label"></span>
                        </button>
                    </template>
                </div>
            </div>

            <!-- Opsi Menginap -->
            <div class="space-y-6">
                <h3 class="text-xl font-black ml-4"><i class="fa-solid fa-list-check text-blue-600 mr-2"></i> Opsi Menginap</h3>
                
                <button type="button" @click="option = 'room_only'" :class="option === 'room_only' ? 'border-blue-600 ring-2 ring-blue-100' : 'border-transparent'" class="w-full glass-panel p-8 rounded-[2.5rem] border-2 transition-all text-left flex justify-between items-center hover:shadow-lg">
                    <div>
                        <h5 class="font-black text-xl">Tanpa Sarapan (Room Only)</h5>
                        <p class="text-slate-400 text-sm">Opsi hemat perjalanan bisnis.</p>
                    </div>
                    <div class="text-2xl font-black text-blue-700">Rp{{ number_format($room->price, 0, ',', '.') }}</div>
                </button>

                <button type="button" @click="option = 'breakfast'" :class="option === 'breakfast' ? 'border-emerald-600 ring-2 ring-emerald-100' : 'border-transparent'" class="w-full glass-panel p-8 rounded-[2.5rem] border-2 transition-all text-left flex justify-between items-center hover:shadow-lg bg-emerald-50/20">
                    <div>
                        <h5 class="font-black text-xl text-emerald-700">Termasuk Sarapan</h5>
                        <p class="text-slate-400 text-sm">Layanan buffet untuk 2 tamu.</p>
                    </div>
                    <div class="text-2xl font-black text-emerald-700">Rp{{ number_format($room->price + $room->price_breakfast, 0, ',', '.') }}</div>
                </button>
            </div>
        </div>

        <!-- Sidebar Reservasi -->
        <div class="space-y-6 lg:sticky lg:top-10 h-fit">
            <form action="{{ route('bookings.store') }}" method="POST" class="glass-panel p-8 rounded-[2.5rem] shadow-xl border-t-8 border-blue-600">
                @csrf
                <h4 class="font-black text-slate-800 mb-6 flex items-center gap-2"><i class="fa-solid fa-file-invoice text-blue-600"></i> Detail Reservasi</h4>
                
                <input type="hidden" name="room_id" value="{{ $room->id }}">
                <input type="hidden" name="booking_option" :value="option">

                <div class="space-y-4">
                    <div>
                        <label class="text-xs font-bold text-slate-400 ml-2 uppercase tracking-widest">Tanggal Check-in</label>
                        <input type="text" name="check_in" :value="checkIn" readonly placeholder="Pilih di kalender..." class="w-full p-4 bg-slate-100 rounded-2xl font-bold border-0 focus:ring-2 focus:ring-blue-500">
                    </div>
                    <div>
                        <label class="text-xs font-bold text-slate-400 ml-2 uppercase tracking-widest">Tanggal Check-out</label>
                        <input type="text" name="check_out" :value="checkOut" readonly placeholder="Pilih di kalender..." class="w-full p-4 bg-slate-100 rounded-2xl font-bold border-0 focus:ring-2 focus:ring-blue-500">
                    </div>
                    
                    <!-- INPUT NOMOR HP (WAJIB DITAMBAHKAN) -->
                    <div>
                        <label class="text-xs font-bold text-slate-400 ml-2 uppercase tracking-widest">Nomor Telepon (WhatsApp)</label>
                        <input type="number" name="phone_number" required placeholder="Contoh: 0812345678" class="w-full p-4 bg-slate-50 border-2 border-slate-100 rounded-2xl font-bold focus:border-blue-500 focus:ring-0 outline-none transition">
                    </div>
                </div>

                <button type="submit" 
                    :disabled="!checkIn || !checkOut" 
                    :class="!checkIn || !checkOut ? 'opacity-50 cursor-not-allowed' : 'hover:bg-blue-700'"
                    class="w-full mt-8 bg-blue-600 text-white py-4 rounded-2xl font-black uppercase transition shadow-lg shadow-blue-600/30">
                    Booking Sekarang
                </button>
            </form>

            <!-- Fasilitas -->
            <div class="glass-panel p-8 rounded-[2.5rem]">
                <h4 class="font-black text-xs uppercase text-slate-400 mb-4 tracking-widest">Fasilitas Kamar</h4>
                <ul class="space-y-4 font-bold text-slate-700">
                    <li><i class="fa-solid fa-wifi text-blue-600 w-6"></i> Wifi Kecepatan Tinggi</li>
                    <li><i class="fa-solid fa-snowflake text-blue-600 w-6"></i> AC Dingin</li>
                    <li><i class="fa-solid fa-tv text-blue-600 w-6"></i> Smart TV 4K</li>
                </ul>
            </div>
        </div>
    </div>
</main>

<script>
    document.addEventListener('alpine:init', () => {
        Alpine.data('calendarComponent', (bookedDates) => ({
            bookedDates: bookedDates || [],
            currentDate: new Date(),
            checkIn: '',
            checkOut: '',
            option: 'room_only',
            
            get currentMonthName() { 
                return this.currentDate.toLocaleString('id-ID', { month: 'long', year: 'numeric' }); 
            },
            
            get calendarDays() {
                const year = this.currentDate.getFullYear();
                const month = this.currentDate.getMonth();
                const firstDay = new Date(year, month, 1).getDay();
                const daysInMonth = new Date(year, month + 1, 0).getDate();
                let days = [];
                for(let i=0; i < firstDay; i++) days.push({ label: '', date: null });
                for(let i=1; i <= daysInMonth; i++) {
                    const date = new Date(year, month, i);
                    const offset = date.getTimezoneOffset();
                    const adjustedDate = new Date(date.getTime() - (offset * 60 * 1000));
                    const dateStr = adjustedDate.toISOString().split('T')[0];
                    days.push({ label: i, date: dateStr });
                }
                return days;
            },

            isBooked(date) { return this.bookedDates.includes(date); },
            
            // Logic agar tanggal kemarin tidak bisa diklik
            isPast(date) {
                if (!date) return false;
                const today = new Date();
                today.setHours(0,0,0,0);
                return new Date(date) < today;
            },

            isSelected(date) { 
                return date === this.checkIn || date === this.checkOut || (this.checkIn && this.checkOut && date > this.checkIn && date < this.checkOut); 
            },

            selectDate(date) {
                if (this.isBooked(date) || this.isPast(date)) return;
                
                if (!this.checkIn || (this.checkIn && this.checkOut)) { 
                    this.checkIn = date; 
                    this.checkOut = ''; 
                } 
                else if (date < this.checkIn) { 
                    this.checkIn = date; 
                } 
                else if (date === this.checkIn) {
                    this.checkIn = '';
                }
                else { 
                    this.checkOut = date; 
                }
            },

            prevMonth() { 
                this.currentDate.setMonth(this.currentDate.getMonth() - 1); 
                this.currentDate = new Date(this.currentDate); 
            },
            nextMonth() { 
                this.currentDate.setMonth(this.currentDate.getMonth() + 1); 
                this.currentDate = new Date(this.currentDate); 
            }
        }));
    });
</script>
</body>
</html>