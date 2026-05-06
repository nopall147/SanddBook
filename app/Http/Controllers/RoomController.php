<?php

namespace App\Http\Controllers;

use App\Models\RoomType;
use App\Models\Category;
use App\Models\Hotel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class RoomController extends Controller
{
    /**
     * TAMPILAN USER: Menampilkan daftar kamar dengan filter
     */
    public function index(Request $request)
    {
        $location = $request->query('location');
        $type_id = $request->query('type'); 
        $capacity = $request->query('capacity');
        $max_price = $request->query('max_price');

        $rooms = RoomType::query()
            ->when($location, function ($query, $location) {
                return $query->where('location', 'like', "%$location%");
            })
            ->when($type_id, function ($query, $type_id) {
                return $query->where('category_id', $type_id);
            })
            ->when($capacity, function ($query, $capacity) {
                return $query->where('capacity', '>=', $capacity);
            })
            ->when($max_price, function ($query, $max_price) {
                return $query->where('price', '<=', $max_price);
            })
            ->latest()
            ->get();

        $categories = Category::all();
        $locations = RoomType::select('location')->distinct()->get();

        return view('rooms.index', compact('rooms', 'categories', 'locations'));
    }

    /**
     * TAMPILAN DETAIL
     */
    public function show($id)
    {
        $room = RoomType::with('category')->findOrFail($id);
        $recommendations = RoomType::where('location', $room->location)
                            ->where('id', '!=', $id)
                            ->take(3)
                            ->get();

        return view('rooms.show', compact('room', 'recommendations'));
    }

    /**
     * TAMPILAN ADMIN: Daftar Tipe Kamar
     */
    public function adminIndex()
    {
        // Diubah: Mengambil RoomType karena tabel 'rooms' (unit) belum Anda buat
        $rooms = RoomType::with(['category', 'hotel'])->latest()->get();
        $roomTypes = RoomType::all(); 

        return view('admin.rooms', compact('rooms', 'roomTypes'));
}

    /**
     * TAMPILAN CREATE TIPE KAMAR
     */
    public function create()
    {
        $categories = Category::all();
        $hotels = Hotel::all(); 
        return view('admin.rooms_create', compact('categories', 'hotels'));
    }

    /**
     * SIMPAN DATA TIPE KAMAR (CREATE)
     */
    public function store(Request $request)
    {
        $request->validate([
            'hotel_id'        => 'required|exists:hotels,id',
            'property_name'   => 'required|string|max:255',
            'category_id'     => 'required|exists:categories,id',
            'location'        => 'required|string',
            'price'           => 'required|numeric|min:0',
            'capacity'        => 'required|integer|min:1',
            'description'     => 'required|string',
            'image'           => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'price_breakfast' => 'nullable|numeric|min:0', 
        ]);

        $data = $request->all();

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('rooms', 'public');
        }

        $data['price_breakfast'] = $request->price_breakfast ?? 0;

        RoomType::create($data);

        return redirect()->route('admin.rooms')->with('success', 'Kamar berhasil ditambahkan!');
    }

    /**
     * HAPUS DATA TIPE KAMAR
     */
    public function destroy($id)
    {
        $room = RoomType::findOrFail($id);

        if ($room->image) {
            Storage::disk('public')->delete($room->image);
        }

        $room->delete();
        return redirect()->route('admin.rooms')->with('success', 'Kamar telah berhasil dihapus!');
    }

    /**
     * TAMPILAN EDIT
     */
    public function edit($id)
    {
        $room = RoomType::findOrFail($id);
        $categories = Category::all(); 
        $hotels = Hotel::all();
        
        return view('admin.rooms_edit', compact('room', 'categories', 'hotels'));
    }
}