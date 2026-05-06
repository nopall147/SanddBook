<?php

namespace App\Http\Controllers;

use App\Models\RoomType;
use App\Models\Category;
use App\Models\RestaurantMenu;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    /**
     * Menampilkan halaman utama dengan data dinamis
     */
    public function index()
    {
        // 1. Mengambil semua data tipe kamar untuk ditampilkan
        $roomTypes = RoomType::all();

        // 2. Mengambil semua kategori untuk dropdown filter/pencarian
        $categories = Category::all();

        // 3. Mengambil lokasi unik (distinct) dari database untuk dropdown "Destinasi"
        $locations = RoomType::select('location')
            ->distinct()
            ->whereNotNull('location')
            ->orderBy('location', 'asc')
            ->get();

        // 4. Mengambil menu restoran - DIBATASI HANYA 3 MENU
        // Kita gunakan latest() agar yang muncul adalah 3 menu terbaru yang diinput
        $menus = RestaurantMenu::latest()->take(3)->get(); 

        // Mengirimkan semua data ke view 'welcome'
        return view('welcome', compact('roomTypes', 'menus', 'categories', 'locations'));
    }
}