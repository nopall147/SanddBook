<?php

namespace App\Http\Controllers;

// Import Facades dan Models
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
     * Menampilkan daftar Tipe Kamar (Room Types)
     */
    public function rooms() {
        $user = Auth::user();
        if ($user->role !== 'manager') return abort(403);

        $rooms = RoomType::with(['category', 'hotel'])
            ->where('hotel_id', $user->hotel_id)
            ->latest()
            ->get();

        $categories = Category::all(); 
        $hotels = Hotel::all(); 
        
        return view('admin.rooms_create', compact('rooms', 'categories', 'hotels'));
    }

    /**
     * Menampilkan daftar Unit Kamar (Specific Rooms/Numbers)
     * PERBAIKAN: Mengarahkan ke view 'admin.rooms' agar sesuai rute /manager/units
     */
    public function manageRooms() {
        $user = Auth::user();
        if ($user->role !== 'manager') return abort(403);

        // Load relasi roomType DAN hotel di dalamnya agar tidak muncul "N/A"
        $rooms = Room::with(['roomType.hotel'])
            ->whereHas('roomType', function($q) use ($user) {
                $q->where('hotel_id', $user->hotel_id);
            })
            ->latest()
            ->get();

        $roomTypes = RoomType::where('hotel_id', $user->hotel_id)->get(); 
        
        // Pastikan view ini adalah file yang berisi tabel nomor kamar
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

        Room::create([
            'room_type_id' => $request->room_type_id,
            'room_number'  => $request->room_number,
            'status'       => $request->status,
        ]);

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

    // Ambil data menu milik hotel manager tersebut
    $menus = RestaurantMenu::where('hotel_id', $user->hotel_id)->get();
    
    // AMBIL DATA HOTEL: Baris ini yang menyebabkan error jika terlewat
    $hotels = Hotel::all(); 
    
    // Kirimkan variabel $hotels ke view
    return view('admin.restaurant', compact('menus', 'hotels'));
}

    public function storeMenu(Request $request) {
        $user = Auth::user();
        if ($user->role !== 'manager') return abort(403);
        
        $request->validate([
            'name' => 'required|string|max:255',
            'price' => 'required|numeric',
            'description' => 'required|string',
            'foto_url' => 'required|image|mimes:jpeg,png,jpg|max:2048'
        ]);

        $data = $request->except(['_token', 'foto_url']); 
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
        if (Auth::user()->role !== 'manager') return abort(403);
        
        $orders = RestaurantOrder::where('hotel_id', Auth::user()->hotel_id)
            ->latest()
            ->get();

        return view('admin.orders', compact('orders'));
    }
}