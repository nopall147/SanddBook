<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use App\Models\Room; 
use App\Models\RoomType;
use App\Models\RestaurantMenu;
use App\Models\RestaurantOrder;
use App\Models\Category; 
use App\Models\Hotel;
use App\Models\User;

class AdminController extends Controller
{
    /**
     * Dashboard Utama
     */
    public function index() {
        /** @var \App\Models\User $user */
        $user = Auth::user();

        if ($user->role == 'admin') {
            $countManagers = User::where('role', 'manager')->count();
            $countClients  = User::where('role', 'client')->count();
            return view('admin.index', compact('countManagers', 'countClients'));
        } 
        else {
            $hotelId = $user->hotel_id;
            if (!$hotelId) {
                return view('admin.index', ['countRoomTypes' => 0, 'countRooms' => 0, 'countOrders' => 0]);
            }

            $countRoomTypes = RoomType::where('hotel_id', $hotelId)->count();
            $countRooms = Room::whereHas('roomType', function($q) use ($hotelId) {
                $q->where('hotel_id', $hotelId);
            })->count();

            $countOrders = 0;
            if (Schema::hasTable('restaurant_orders')) {
                $countOrders = RestaurantOrder::where('hotel_id', $hotelId)->count();
            }

            return view('admin.index', compact('countRoomTypes', 'countRooms', 'countOrders'));
        }
    }

    // --- MANAJEMEN USER (ADMIN ONLY) ---

    public function manageManagers() {
        if (Auth::user()->role !== 'admin') return abort(403);
        $managers = User::where('role', 'manager')->with('hotel')->get();
        $hotels = Hotel::all();
        return view('admin.manage_managers', compact('managers', 'hotels'));
    }

    public function storeManager(Request $request) {
        if (Auth::user()->role !== 'admin') return abort(403);
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8',
            'hotel_id' => 'required|exists:hotels,id', 
        ]);

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => 'manager',
            'hotel_id' => $request->hotel_id, 
            'is_verified' => 1
        ]);

        return back()->with('success', 'Akun Manager berhasil didaftarkan!');
    }

    public function destroyManager($id) {
        if (Auth::user()->role !== 'admin') return abort(403);
        $manager = User::where('id', $id)->where('role', 'manager')->firstOrFail();
        $manager->delete();
        return back()->with('success', 'Akun Manager berhasil dihapus!');
    }

    // --- MANAJEMEN OPERASIONAL (MANAGER ONLY) ---

/**
 * Menampilkan daftar Tipe Kamar
 */
public function rooms() {
    $user = Auth::user();
    if ($user->role !== 'manager') return abort(403);

    // 1. Ambil data tipe kamar milik hotel manager
    $rooms = RoomType::with(['category', 'hotel'])
        ->where('hotel_id', $user->hotel_id)
        ->latest()
        ->get();

    // 2. AMBIL DATA HOTEL (Ini yang tadi hilang)
    // Manager hanya boleh melihat hotel miliknya sendiri
    $hotels = Hotel::where('id', $user->hotel_id)->get(); 

    // 3. AMBIL DATA KATEGORI (Ini juga dibutuhkan untuk dropdown)
    $categories = Category::all(); 
    
    // Kirim semua variabel ke view
    return view('admin.rooms_create', compact('rooms', 'categories', 'hotels'));
}

    /**
     * Menampilkan FORM untuk Tambah Tipe Kamar Baru
     * Ini fungsi yang sebelumnya hilang dan bikin link macet
     */
    public function createRoom() {
        $user = Auth::user();
        if ($user->role !== 'manager') return abort(403);

        $categories = Category::all(); 
        $hotels = Hotel::where('id', $user->hotel_id)->get(); 
        
        return view('admin.create_room_form', compact('categories', 'hotels'));
    }

    /**
     * Menyimpan Tipe Kamar Baru
     */
    public function storeRoom(Request $request) {
        $user = Auth::user();
        if ($user->role !== 'manager') return abort(403);

        $validated = $request->validate([
            'hotel_id' => 'required|exists:hotels,id',
            'category_id' => 'required|exists:categories,id',
            'property_name' => 'required|string|max:255',
            'price' => 'required|numeric',
            'price_breakfast' => 'required|numeric',
            'location' => 'required|string',
            'description' => 'required|string',
            'capacity' => 'required|integer',
            'image' => 'required|image|mimes:jpeg,png,jpg|max:2048'
        ]);

        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')->store('rooms', 'public');
        }

        RoomType::create($validated);

        // Redirect kembali ke halaman DAFTAR (Tabel)
        return redirect()->route('admin.rooms')->with('success', 'Tipe kamar berhasil ditambahkan!');
    }

    public function destroyRoomType($id) {
        $user = Auth::user();
        $roomType = RoomType::where('id', $id)->where('hotel_id', $user->hotel_id)->firstOrFail();
        $roomType->delete();
        return back()->with('success', 'Tipe kamar berhasil dihapus!');
    }

    /**
     * Menampilkan DAFTAR Unit Kamar (Nomor Kamar)
     */
    public function manageRooms() {
        $user = Auth::user();
        if ($user->role !== 'manager') return abort(403);

        $rooms = Room::with(['roomType.hotel'])
            ->whereHas('roomType', function($q) use ($user) {
                $q->where('hotel_id', $user->hotel_id);
            })
            ->latest()
            ->get();

        $roomTypes = RoomType::where('hotel_id', $user->hotel_id)->get(); 
        
        return view('admin.rooms', compact('rooms', 'roomTypes'));
    }

    public function storeRoomUnit(Request $request) {
        if (Auth::user()->role !== 'manager') return abort(403);

        $request->validate([
            'room_type_id' => [
                'required',
                Rule::exists('room_types', 'id')->where(function ($query) {
                    $query->where('hotel_id', Auth::user()->hotel_id);
                }),
            ],
            'room_number'  => 'required|string|max:50',
            'status'       => 'required|in:available,booked,maintenance',
        ]);

        Room::create($request->only(['room_type_id', 'room_number', 'status']));

        return back()->with('success', 'Unit kamar berhasil ditambahkan!');
    }

    public function destroyRoomUnit($id) {
        if (Auth::user()->role !== 'manager') return abort(403);
        
        $room = Room::where('id', $id)->whereHas('roomType', function($q) {
            $q->where('hotel_id', Auth::user()->hotel_id);
        })->firstOrFail();

        $room->delete();
        return back()->with('success', 'Unit kamar berhasil dihapus!');
    }

    // --- MANAJEMEN RESTORAN ---

    public function restaurant() {
        $user = Auth::user();
        if ($user->role !== 'manager') return abort(403);

        $menus = RestaurantMenu::where('hotel_id', $user->hotel_id)->get();
        $hotels = Hotel::where('id', $user->hotel_id)->get(); 
        
        return view('admin.restaurant', compact('menus', 'hotels'));
    }

    public function storeMenu(Request $request) {
        $user = Auth::user();
        if ($user->role !== 'manager') return abort(403);
        
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'price' => 'required|numeric',
            'description' => 'required|string',
            'foto_url' => 'required|image|mimes:jpeg,png,jpg|max:2048'
        ]);

        $data = $validated;
        $data['hotel_id'] = $user->hotel_id;

        if ($request->hasFile('foto_url')) {
            $data['foto_url'] = $request->file('foto_url')->store('menus', 'public');
        }
        
        RestaurantMenu::create($data);
        return redirect()->route('admin.restaurant')->with('success', 'Menu berhasil ditambahkan!');
    }

    public function destroyMenu($id) {
        $menu = RestaurantMenu::where('id', $id)
                    ->where('hotel_id', Auth::user()->hotel_id)
                    ->firstOrFail();
        $menu->delete();
        return back()->with('success', 'Menu berhasil dihapus!');
    }

    public function viewOrders() {
        $user = Auth::user();
        if ($user->role !== 'manager') return abort(403);
        
        $orders = RestaurantOrder::with(['guest', 'hotel'])
            ->where('hotel_id', $user->hotel_id)
            ->latest()
            ->get();

        return view('admin.orders', compact('orders'));
    }
}