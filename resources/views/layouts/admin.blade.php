<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - SanddBook</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <!-- AlpineJS untuk interaksi dropdown/modal jika diperlukan -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
</head>
<body class="bg-slate-100 flex">

    <aside class="w-72 bg-slate-900 h-screen sticky top-0 text-white p-6 shadow-2xl flex flex-col">
        <!-- Logo & Status Role -->
        <div class="mb-10">
            <div class="text-2xl font-black text-blue-400 tracking-tighter italic">Sandd<span class="text-white">Book</span></div>
            <div class="mt-2 inline-block px-3 py-1 rounded-lg bg-slate-800 border border-slate-700">
                <p class="text-[10px] font-black uppercase tracking-widest text-slate-400">
                    Role: <span class="text-blue-400">{{ auth()->user()->role }}</span>
                </p>
            </div>
        </div>

        <nav class="space-y-2 flex-1">
            <!-- Menu Dashboard: Bisa diakses semua role -->
            <a href="{{ route('admin.index') }}" class="flex items-center p-3 hover:bg-slate-800 rounded-2xl transition group {{ request()->routeIs('admin.index') ? 'bg-blue-600 text-white' : 'text-slate-400' }}">
                <i class="fa-solid fa-gauge mr-3 w-5"></i> Dashboard
            </a>

            <!-- MENU KHUSUS SUPER ADMIN: Manajemen Akun & Hotel -->
            @if(auth()->user()->role == 'admin')
                <div class="pt-6 pb-2">
                    <p class="text-[10px] font-black text-slate-500 uppercase tracking-[0.2em] ml-3">User Management</p>
                </div>
                
                {{-- Link Kelola Manager sudah diaktifkan --}}
                <a href="{{ route('admin.manage_managers') }}" class="flex items-center p-3 hover:bg-slate-800 rounded-2xl transition group {{ request()->routeIs('admin.manage_managers') ? 'bg-blue-600 text-white' : 'text-slate-400' }}">
                    <i class="fa-solid fa-users-gear mr-3 w-5"></i> Kelola Manager
                </a>

                {{-- Link Daftar Hotel sudah diaktifkan --}}
                <a href="{{ route('admin.hotels') }}" class="flex items-center p-3 hover:bg-slate-800 rounded-2xl transition group {{ request()->routeIs('admin.hotels') ? 'bg-blue-600 text-white' : 'text-slate-400' }}">
                    <i class="fa-solid fa-hotel mr-3 w-5"></i> Daftar Hotel
                </a>
            @endif

            <!-- MENU KHUSUS MANAGER: Operasional Hotel -->
            @if(auth()->user()->role == 'manager')
                <div class="pt-6 pb-2">
                    <p class="text-[10px] font-black text-slate-500 uppercase tracking-[0.2em] ml-3">Operasional</p>
                </div>
                
                <a href="{{ route('admin.rooms') }}" class="flex items-center p-3 hover:bg-slate-800 rounded-2xl transition group {{ request()->routeIs('admin.rooms') ? 'bg-blue-600 text-white' : 'text-slate-400' }}">
                    <i class="fa-solid fa-bed mr-3 w-5"></i> Kelola Kamar
                </a>

                <a href="{{ route('admin.restaurant') }}" class="flex items-center p-3 hover:bg-slate-800 rounded-2xl transition group {{ request()->routeIs('admin.restaurant') ? 'bg-blue-600 text-white' : 'text-slate-400' }}">
                    <i class="fa-solid fa-utensils mr-3 w-5"></i> Kelola Restoran
                </a>
                
                <a href="{{ route('admin.orders') }}" class="flex items-center p-3 hover:bg-slate-800 rounded-2xl transition group {{ request()->routeIs('admin.orders') ? 'bg-blue-600 text-white' : 'text-slate-400' }}">
                    <i class="fa-solid fa-clipboard-list mr-3 w-5"></i> Kelola Pesanan
                </a>
            @endif

            <div class="mt-10 pt-6 border-t border-slate-800">
                <!-- Logout & Web Utama -->
                <a href="{{ route('home') }}" class="flex items-center p-3 text-slate-400 hover:text-white transition group mb-2">
                    <i class="fa-solid fa-house mr-3 w-5"></i> Web Utama
                </a>

                <form action="{{ route('logout') }}" method="POST" class="block">
                    @csrf
                    <button type="submit" class="w-full flex items-center p-3 text-red-400 hover:bg-red-500/10 rounded-2xl transition group">
                        <i class="fa-solid fa-right-from-bracket mr-3 w-5"></i> Keluar
                    </button>
                </form>
            </div>
        </nav>
    </aside>

    <!-- Content Area -->
    <div class="flex-1 overflow-y-auto h-screen bg-slate-50">
        @yield('content')
    </div>

</body>
</html>