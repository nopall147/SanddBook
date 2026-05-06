@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-[#f8fafc] pb-20 pt-10">
    <div class="max-w-7xl mx-auto px-6">
        
        <!-- Header Halaman -->
        <div class="flex items-center gap-4 mb-10">
            <a href="{{ url()->previous() }}" class="w-10 h-10 bg-white rounded-full flex items-center justify-center shadow-sm border border-slate-100 text-slate-600 hover:bg-slate-50 transition">
                <i class="fa-solid fa-arrow-left"></i>
            </a>
            <h1 class="text-4xl font-black text-slate-800 tracking-tight">Konfirmasi Pesanan</h1>
        </div>

        <div class="flex flex-col lg:flex-row gap-8">
            <!-- KIRI: INFORMASI PEMESAN & METODE -->
            <div class="lg:w-2/3 space-y-6">
                
                <!-- Card Informasi Pemesan -->
                <div class="bg-white rounded-[2.5rem] p-10 shadow-sm border border-slate-100">
                    <div class="flex items-center gap-4 mb-8">
                        <div class="w-12 h-12 bg-blue-500/10 rounded-2xl flex items-center justify-center text-blue-600">
                            <i class="fa-solid fa-user-check text-xl"></i>
                        </div>
                        <h2 class="text-xl font-black text-slate-800">Informasi Pemesan</h2>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2">Nama Lengkap</label>
                            <div class="w-full p-4 bg-slate-50 border border-slate-100 rounded-2xl font-bold text-slate-700">
                                {{ Auth::user()->name }}
                            </div>
                        </div>
                        <div>
                            <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2">Email Terdaftar</label>
                            <div class="w-full p-4 bg-slate-50 border border-slate-100 rounded-2xl font-bold text-slate-700">
                                {{ Auth::user()->email }}
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Card Metode Pembayaran -->
                <div class="bg-white rounded-[2.5rem] p-10 shadow-sm border border-slate-100">
                    <div class="flex items-center gap-4 mb-8">
                        <div class="w-12 h-12 bg-emerald-500/10 rounded-2xl flex items-center justify-center text-emerald-600">
                            <i class="fa-solid fa-wallet text-xl"></i>
                        </div>
                        <h2 class="text-xl font-black text-slate-800">Metode Pembayaran</h2>
                    </div>

                    <div class="space-y-4">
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

                        <div class="flex items-center justify-between p-4 bg-slate-50 border border-slate-100 rounded-2xl opacity-60">
                            <div class="flex items-center gap-4">
                                <div class="w-10 h-10 bg-white rounded-xl flex items-center justify-center shadow-sm">
                                    <i class="fa-solid fa-mobile-screen-button text-slate-600"></i>
                                </div>
                                <div>
                                    <p class="text-sm font-bold text-slate-700">E-Wallet</p>
                                    <p class="text-[10px] text-slate-400 font-bold uppercase tracking-widest">GoPay, OVO, Dana, LinkAja</p>
                                </div>
                            </div>
                            <i class="fa-solid fa-circle-check text-emerald-500"></i>
                        </div>

                        <div class="flex items-center justify-between p-4 bg-slate-50 border border-slate-100 rounded-2xl opacity-60">
                            <div class="flex items-center gap-4">
                                <div class="w-10 h-10 bg-white rounded-xl flex items-center justify-center shadow-sm">
                                    <i class="fa-solid fa-building-columns text-slate-600"></i>
                                </div>
                                <div>
                                    <p class="text-sm font-bold text-slate-700">Virtual Account / M-Banking</p>
                                    <p class="text-[10px] text-slate-400 font-bold uppercase tracking-widest">BCA, Mandiri, BNI, BRI</p>
                                </div>
                            </div>
                            <i class="fa-solid fa-circle-check text-emerald-500"></i>
                        </div>
                    </div>

                    <div class="mt-6 p-4 bg-blue-50 rounded-2xl border border-blue-100">
                        <div class="flex gap-3">
                            <i class="fa-solid fa-circle-info text-blue-500 mt-0.5"></i>
                            <p class="text-[11px] text-blue-700 leading-relaxed font-medium">
                                Metode pembayaran spesifik akan Anda pilih melalui gerbang pembayaran aman <strong>Midtrans</strong> setelah menekan tombol konfirmasi di samping.
                            </p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- KANAN: RINGKASAN PESANAN -->
            <div class="lg:w-1/3">
                <div class="bg-white rounded-[2.5rem] p-8 shadow-sm border border-slate-100 sticky top-10">
                    <h2 class="text-xl font-black text-slate-800 mb-8">Ringkasan Pesanan</h2>

                    <div class="space-y-6 mb-8">
                        @foreach($items as $item)
                        <div class="flex items-center gap-4">
                            <div class="w-16 h-16 rounded-2xl bg-slate-100 flex-shrink-0 overflow-hidden border border-slate-100">
                                <img src="{{ $item['image'] }}" 
                                     onerror="this.onerror=null;this.src='{{ asset('images/food-placeholder.jpg') }}';" 
                                     class="w-full h-full object-cover">
                            </div>
                            <div class="flex-1">
                                <h3 class="font-black text-slate-800 text-sm">{{ $item['name'] }}</h3>
                                <p class="text-xs text-slate-400 font-bold uppercase tracking-widest mt-1">
                                    {{ $item['quantity'] }} Porsi
                                </p>
                            </div>
                        </div>
                        @endforeach
                    </div>

                    <div class="border-t border-slate-100 pt-6 mb-8">
                        <div class="flex justify-between items-center mb-2">
                            <span class="text-slate-400 text-xs font-bold uppercase tracking-widest">Total Bayar</span>
                        </div>
                        <div class="text-3xl font-black text-blue-600">
                            Rp{{ number_format($totalPrice, 0, ',', '.') }}
                        </div>
                    </div>

                    <button id="pay-button" class="w-full bg-[#0f172a] hover:bg-slate-800 text-white py-5 rounded-2xl font-black transition-all shadow-xl shadow-slate-900/10 active:scale-95 uppercase tracking-widest text-sm">
                        KONFIRMASI & BAYAR
                    </button>
                    
                    <p class="text-[10px] text-center text-slate-400 font-bold mt-6 uppercase tracking-widest">
                        Order ID: {{ $orderId }}
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Script Midtrans Snap -->
<script src="https://app.sandbox.midtrans.com/snap/snap.js" data-client-key="{{ config('services.midtrans.clientKey') }}"></script>
<!-- SweetAlert2 untuk notifikasi sukses -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
    const payButton = document.getElementById('pay-button');
    payButton.addEventListener('click', function () {
        window.snap.pay('{{ $snapToken }}', {
            onSuccess: function (result) {
                // Tampilkan loading saat memproses konfirmasi ke server
                Swal.fire({
                    title: 'Memproses Pembayaran...',
                    text: 'Mohon tunggu sebentar',
                    allowOutsideClick: false,
                    didOpen: () => {
                        Swal.showLoading();
                    }
                });

                fetch("{{ route('restaurant.confirm') }}", {
                    method: "POST",
                    headers: {
                        "Content-Type": "application/json",
                        "X-CSRF-TOKEN": "{{ csrf_token() }}"
                    },
                    body: JSON.stringify({ order_id: '{{ $orderId }}' })
                }).then(response => {
                    if (response.ok) {
                        // Redirect ke halaman home dengan parameter status success_order
                        window.location.href = "{{ route('home') }}?status=success_order";
                    } else {
                        Swal.fire('Error', 'Gagal mengonfirmasi pesanan ke server.', 'error');
                    }
                }).catch(error => {
                    Swal.fire('Error', 'Terjadi kesalahan koneksi.', 'error');
                });
            },
            onPending: function (result) {
                window.location.href = "{{ route('home') }}?status=pending";
            },
            onError: function (result) {
                Swal.fire('Gagal', 'Pembayaran gagal dilakukan.', 'error');
            },
            onClose: function () {
                console.log('User menutup popup tanpa membayar.');
            }
        });
    });
</script>
@endsection