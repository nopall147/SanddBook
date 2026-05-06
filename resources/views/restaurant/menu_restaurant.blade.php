@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-slate-950 text-white pb-20" x-data="restaurantCart()" x-cloak>
    <div class="max-w-7xl mx-auto px-6 pt-20">
        <!-- Tombol Kembali -->
        <a href="{{ route('restaurant.index') }}" class="inline-flex items-center text-slate-400 hover:text-white transition mb-10 font-bold group">
            <i class="fa-solid fa-arrow-left mr-3 group-hover:-translate-x-2 transition-transform"></i> Kembali ke Daftar Restoran
        </a>

        <div class="flex flex-col lg:flex-row gap-12">
            <!-- KIRI: DAFTAR MENU -->
            <div class="lg:w-2/3">
                <div class="mb-12">
                    <span class="bg-blue-600/20 text-blue-400 px-5 py-1.5 rounded-full text-xs font-black uppercase tracking-widest border border-blue-500/30 mb-4 inline-block">
                        RESTORAN RESMI
                    </span>
                    <h2 class="text-5xl font-black tracking-tight">{{ $propertyName }}</h2>
                    <p class="text-slate-400 mt-2">Daftar hidangan spesial hari ini.</p>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    @forelse($menus as $menu)
                    <div class="group bg-white/5 border border-white/10 p-5 rounded-[2.5rem] flex items-center gap-5 hover:bg-white/10 transition-all">
                        <img src="{{ asset('storage/'.$menu->foto_url) }}" class="w-24 h-24 rounded-3xl object-cover shadow-2xl border border-white/5">
                        <div class="flex-1">
                            <h3 class="font-bold text-lg leading-tight mb-1">{{ $menu->name }}</h3>
                            <p class="text-blue-400 font-black">Rp{{ number_format($menu->price, 0, ',', '.') }}</p>
                        </div>
                        <button @click="addItem({ id: {{ $menu->id }}, name: '{{ $menu->name }}', price: {{ $menu->price }}, image: '{{ asset('storage/'.$menu->foto_url) }}' })"
                                class="bg-blue-600/10 text-blue-400 w-12 h-12 rounded-2xl flex items-center justify-center hover:bg-blue-600 hover:text-white transition-all active:scale-90">
                            <i class="fa-solid fa-plus"></i>
                        </button>
                    </div>
                    @empty
                    <div class="col-span-2 py-20 text-center opacity-30 italic">
                        <i class="fa-solid fa-utensils text-4xl mb-4 block"></i>
                        Belum ada menu tersedia untuk restoran ini.
                    </div>
                    @endforelse
                </div>
            </div>

            <!-- KANAN: SIDEBAR CHECKOUT -->
            <div class="lg:w-1/3">
                <div class="sticky top-28 bg-[#0f172a]/80 border border-white/10 rounded-[2.5rem] p-8 shadow-2xl backdrop-blur-xl">
                    <h3 class="text-2xl font-black mb-8 flex items-center gap-3">
                        <i class="fa-solid fa-receipt text-blue-500"></i> Checkout
                    </h3>

                    <!-- Menampilkan Error jika Validasi Laravel Gagal -->
                    @if($errors->any())
                        <div class="mb-6 p-4 bg-red-500/10 border border-red-500/20 rounded-2xl text-red-400 text-[10px] font-bold uppercase tracking-wider">
                            {{ $errors->first() }}
                        </div>
                    @endif

                    <form action="{{ route('restaurant.order') }}" method="POST">
                        @csrf
                        <div class="space-y-6 max-h-[350px] overflow-y-auto pr-2 custom-scrollbar mb-10">
                            <template x-for="(item, index) in cart" :key="item.id">
                                <div class="flex items-center justify-between group">
                                    <div class="flex items-center gap-4">
                                        <img :src="item.image" class="w-12 h-12 rounded-xl object-cover border border-white/5">
                                        <div>
                                            <p class="font-bold text-sm" x-text="item.name"></p>
                                            <p class="text-blue-400 text-xs font-black" x-text="formatRupiah(item.price * item.quantity)"></p>
                                        </div>
                                    </div>
                                    
                                    <div class="flex items-center bg-white/5 rounded-full p-1 border border-white/10">
                                        <button type="button" @click="updateQty(item.id, -1)" class="w-6 h-6 hover:text-red-500 transition flex items-center justify-center">-</button>
                                        <span class="w-8 text-center text-xs font-black" x-text="item.quantity"></span>
                                        <button type="button" @click="updateQty(item.id, 1)" class="w-6 h-6 hover:text-blue-500 transition flex items-center justify-center">+</button>
                                    </div>

                                    <!-- HIDDEN INPUT: Data yang dikirim ke RestaurantController@order -->
                                    <input type="hidden" :name="'items['+index+'][menu_id]'" :value="item.id">
                                    <input type="hidden" :name="'items['+index+'][quantity]'" :value="item.quantity">
                                </div>
                            </template>

                            <template x-if="cart.length === 0">
                                <div class="text-center py-20 opacity-20 italic font-black uppercase tracking-widest text-xs">Keranjang Kosong</div>
                            </template>
                        </div>

                        <div class="border-t border-white/10 pt-6">
                            <div class="flex justify-between items-end mb-8">
                                <span class="text-slate-400 font-bold uppercase text-[10px] tracking-widest">Total Bayar</span>
                                <span class="text-4xl font-black text-blue-500" x-text="formatRupiah(totalPrice)"></span>
                            </div>

                            <button type="submit" 
                                    x-show="cart.length > 0"
                                    class="w-full bg-blue-600 hover:bg-blue-700 text-white py-5 rounded-3xl font-black uppercase tracking-widest text-xs transition-all shadow-lg shadow-blue-600/20 active:scale-95">
                                Konfirmasi Pesanan
                            </button>
                            
                            <button type="button" disabled x-show="cart.length === 0"
                                    class="w-full bg-white/5 border border-white/10 text-slate-500 py-5 rounded-3xl font-black uppercase tracking-widest text-xs cursor-not-allowed">
                                Pilih Menu Dahulu
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    function restaurantCart() {
        return {
            cart: [],
            get totalPrice() {
                return this.cart.reduce((sum, item) => sum + (item.price * item.quantity), 0);
            },
            addItem(product) {
                let found = this.cart.find(i => i.id === product.id);
                if (found) {
                    found.quantity++;
                } else {
                    this.cart.push({ ...product, quantity: 1 });
                }
            },
            updateQty(id, amount) {
                let item = this.cart.find(i => i.id === id);
                if (item) {
                    item.quantity += amount;
                    if (item.quantity <= 0) {
                        this.cart = this.cart.filter(i => i.id !== id);
                    }
                }
            },
            formatRupiah(number) {
                return new Intl.NumberFormat('id-ID', {
                    style: 'currency',
                    currency: 'IDR',
                    minimumFractionDigits: 0
                }).format(number);
            }
        }
    }
</script>

<style>
    [x-cloak] { display: none !important; }
    .custom-scrollbar::-webkit-scrollbar { width: 4px; }
    .custom-scrollbar::-webkit-scrollbar-track { background: transparent; }
    .custom-scrollbar::-webkit-scrollbar-thumb { background: rgba(255, 255, 255, 0.1); border-radius: 10px; }
    
    /* Efek Glow pada Text Harga */
    .text-gradient {
        background: linear-gradient(to right, #60a5fa, #3b82f6);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
    }
</style>
@endsection