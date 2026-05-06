<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Konfirmasi Pembayaran - SanddBook</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    
    <!-- SDK Midtrans Snap -->
    <script src="https://app.sandbox.midtrans.com/snap/snap.js" data-client-key="{{ config('services.midtrans.clientKey') }}"></script>
    <!-- SweetAlert2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
    </style>
</head>
<body class="bg-slate-50 text-slate-800 antialiased">
    <main class="py-12 max-w-5xl mx-auto px-6">
        <div class="flex items-center gap-4 mb-8">
            <a href="javascript:history.back()" class="w-10 h-10 flex items-center justify-center bg-white rounded-full shadow-sm hover:bg-slate-100 transition">
                <i class="fa-solid fa-arrow-left text-slate-600"></i>
            </a>
            <h1 class="text-4xl font-black text-slate-900 tracking-tighter">Konfirmasi Pesanan</h1>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            
            {{-- KOLOM KIRI --}}
            <div class="lg:col-span-2 space-y-8">
                
                {{-- Informasi Klien --}}
                <div class="bg-white p-8 rounded-[2.5rem] shadow-sm border border-slate-100">
                    <div class="flex items-center gap-4 mb-8">
                        <div class="w-12 h-12 bg-blue-100 text-blue-600 rounded-2xl flex items-center justify-center">
                            <i class="fa-solid fa-user-check text-xl"></i>
                        </div>
                        <h3 class="font-black text-xl text-slate-800">Informasi Pemesan</h3>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-[10px] font-black uppercase text-slate-400 mb-2 tracking-widest">Nama Lengkap</label>
                            <div class="w-full p-4 bg-slate-50 rounded-2xl font-bold text-slate-700 border border-slate-100">
                                {{ Auth::user()->name }}
                            </div>
                        </div>
                        <div>
                            <label class="block text-[10px] font-black uppercase text-slate-400 mb-2 tracking-widest">Email Terdaftar</label>
                            <div class="w-full p-4 bg-slate-50 rounded-2xl font-bold text-slate-700 border border-slate-100">
                                {{ Auth::user()->email }}
                            </div>
                        </div>
                        <div class="md:col-span-2">
                            <label class="block text-[10px] font-black uppercase text-slate-400 mb-2 tracking-widest text-blue-600">Nomor HP / WhatsApp</label>
                            <div class="w-full p-4 bg-blue-50/50 rounded-2xl font-bold text-slate-800 border-2 border-blue-100">
                                {{ $phone_number }}
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Metode Pembayaran (Sama dengan Restaurant) --}}
                <div class="bg-white rounded-[2.5rem] p-10 shadow-sm border border-slate-100">
                    <div class="flex items-center gap-4 mb-8">
                        <div class="w-12 h-12 bg-emerald-500/10 rounded-2xl flex items-center justify-center text-emerald-600">
                            <i class="fa-solid fa-wallet text-xl"></i>
                        </div>
                        <h2 class="text-xl font-black text-slate-800">Metode Pembayaran</h2>
                    </div>

                    <div class="space-y-4">
                        <!-- QRIS -->
                        <div class="flex items-center justify-between p-4 bg-slate-50 border border-slate-100 rounded-2xl opacity-60">
                            <div class="flex items-center gap-4">
                                <div class="w-10 h-10 bg-white rounded-xl flex items-center justify-center shadow-sm">
                                    <i class="fa-solid fa-qrcode text-slate-600"></i>
                                </div>
                                <div>
                                    <p class="text-sm font-bold text-slate-700">QRIS / GPN</p>
                                    <p class="text-[10px] text-slate-400 font-bold uppercase tracking-widest">Otomatis & Cepat</p>
                                </div>
                            </div>
                            <i class="fa-solid fa-circle-check text-emerald-500"></i>
                        </div>

                        <!-- E-Wallet -->
                        <div class="flex items-center justify-between p-4 bg-slate-50 border border-slate-100 rounded-2xl opacity-60">
                            <div class="flex items-center gap-4">
                                <div class="w-10 h-10 bg-white rounded-xl flex items-center justify-center shadow-sm">
                                    <i class="fa-solid fa-mobile-screen-button text-slate-600"></i>
                                </div>
                                <div>
                                    <p class="text-sm font-bold text-slate-700">E-Wallet</p>
                                    <p class="text-[10px] text-slate-400 font-bold uppercase tracking-widest">GoPay, OVO, Dana</p>
                                </div>
                            </div>
                            <i class="fa-solid fa-circle-check text-emerald-500"></i>
                        </div>
                    </div>

                    <div class="mt-6 p-4 bg-blue-50 rounded-2xl border border-blue-100">
                        <div class="flex gap-3">
                            <i class="fa-solid fa-circle-info text-blue-500 mt-0.5"></i>
                            <p class="text-[11px] text-blue-700 leading-relaxed font-medium">
                                Metode pembayaran akan Anda pilih melalui jendela aman <strong>Midtrans</strong> setelah menekan tombol konfirmasi.
                            </p>
                        </div>
                    </div>
                </div>
            </div>

            {{-- KOLOM KANAN --}}
            <div class="space-y-6">
                <div class="bg-white p-8 rounded-[2.5rem] shadow-sm border border-slate-100 sticky top-12">
                    <h3 class="font-black text-xl mb-6">Ringkasan Kamar</h3>
                    
                    <div class="flex gap-4 mb-6">
                        <div class="w-20 h-20 rounded-2xl overflow-hidden shadow-md">
                            <img src="{{ asset('storage/' . $room->image) }}" class="w-full h-full object-cover">
                        </div>
                        <div>
                            <h4 class="font-black text-slate-800 leading-tight">{{ $room->property_name }}</h4>
                            <span class="inline-block mt-2 px-3 py-1 bg-slate-100 rounded-full text-[10px] font-bold text-slate-500 uppercase tracking-widest">
                                {{ $booking_option == 'breakfast' ? 'Breakfast Incl.' : 'Room Only' }}
                            </span>
                        </div>
                    </div>

                    <div class="space-y-4 py-6 border-y border-slate-50">
                        <div class="flex justify-between text-sm">
                            <span class="font-medium text-slate-400">Tanggal</span>
                            <span class="font-bold text-slate-700 text-right">{{ $check_in }} - {{ $check_out }}</span>
                        </div>
                        <div class="flex justify-between text-sm">
                            <span class="font-medium text-slate-400">Durasi</span>
                            <span class="font-bold text-slate-700">{{ $nights }} Malam</span>
                        </div>
                    </div>

                    <div class="py-6">
                        <p class="text-[10px] font-black uppercase text-slate-400 mb-1 tracking-widest">Total Bayar</p>
                        <h2 class="text-3xl font-black text-blue-600 tracking-tighter italic">
                            Rp{{ number_format($total_price, 0, ',', '.') }}
                        </h2>
                    </div>

                    <button type="button" id="pay-button" class="w-full bg-slate-900 text-white py-5 rounded-[1.8rem] font-black uppercase tracking-widest hover:bg-blue-600 transition-all shadow-xl shadow-slate-900/10 active:scale-95">
                        Konfirmasi & Bayar
                    </button>
                </div>
            </div>
        </div>
    </main>

    <script type="text/javascript">
        const payButton = document.getElementById('pay-button');
        payButton.addEventListener('click', function () {
            window.snap.pay('{{ $snapToken }}', {
                onSuccess: function(result) {
                    Swal.fire({
                        title: 'Memproses Pembayaran...',
                        text: 'Mohon tunggu sebentar',
                        allowOutsideClick: false,
                        didOpen: () => { Swal.showLoading(); }
                    });

                    // Gunakan fetch agar tidak pindah halaman (Popup Style)
                    fetch("{{ route('bookings.confirm') }}", {
                        method: "POST",
                        headers: {
                            "Content-Type": "application/json",
                            "X-CSRF-TOKEN": "{{ csrf_token() }}"
                        },
                        body: JSON.stringify({
                            room_id: "{{ $room->id }}",
                            check_in: "{{ $check_in }}",
                            check_out: "{{ $check_out }}",
                            total_price: "{{ $total_price }}",
                            booking_option: "{{ $booking_option }}",
                            phone_number: "{{ $phone_number }}",
                            payment_method: "midtrans"
                        })
                    }).then(response => {
                        if (response.ok) {
                            // Pindah ke welcome dengan parameter sukses (untuk memicu Swal di welcome)
                            window.location.href = "{{ route('home') }}?status=success_booking";
                        } else {
                            Swal.fire('Error', 'Gagal menyimpan pesanan.', 'error');
                        }
                    });
                },
                onPending: function(result) {
                    window.location.href = "{{ route('home') }}";
                },
                onError: function(result) {
                    Swal.fire('Gagal', 'Pembayaran gagal dilakukan.', 'error');
                }
            });
        });
    </script>
</body>
</html>