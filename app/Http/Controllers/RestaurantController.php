<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Hotel;
use App\Models\RestaurantMenu;
use App\Models\RestaurantOrder;
use App\Models\RestaurantOrderDetail;
use App\Mail\RestaurantReceiptMail; // Pastikan ini ada
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail; // Pastikan ini ada
use Illuminate\Support\Facades\Log;  // Pastikan ini ada
use Midtrans\Config;
use Midtrans\Snap;

class RestaurantController extends Controller
{
    public function index()
    {
        $properties = Hotel::all(); 
        return view('restaurant.index', compact('properties'));
    }

    public function showMenu($propertyName)
    {
        $menus = RestaurantMenu::where('restaurant_name', $propertyName)->get();
        return view('restaurant.menu_restaurant', compact('menus', 'propertyName'));
    }

    public function order(Request $request)
    {
        $request->validate([
            'items' => 'required|array',
            'items.*.menu_id' => 'required|exists:restaurant_menus,id',
            'items.*.quantity' => 'required|integer|min:0', 
        ]);

        $itemsToProcess = [];
        $totalPrice = 0;
        $itemDetails = [];
        $hotelId = null;

        foreach ($request->items as $item) {
            if ($item['quantity'] > 0) {
                $menu = RestaurantMenu::findOrFail($item['menu_id']);
                
                if (!$hotelId) {
                    $hotelId = $menu->hotel_id;
                }

                $itemsToProcess[] = [
                    'menu_id' => $menu->id,
                    'quantity' => $item['quantity'],
                    'price' => $menu->price,
                    'name' => $menu->name,
                    'image' => asset('storage/' . $menu->foto_url)
                ];
                
                $totalPrice += ($menu->price * $item['quantity']);

                $itemDetails[] = [
                    'id' => $menu->id,
                    'price' => (int)$menu->price,
                    'quantity' => (int)$item['quantity'],
                    'name' => substr($menu->name, 0, 45),
                ];
            }
        }

        if (empty($itemsToProcess)) {
            return back()->withErrors(['message' => 'Silakan pilih setidaknya satu menu makanan!']);
        }

        Config::$serverKey = config('services.midtrans.serverKey');
        Config::$isProduction = config('services.midtrans.isProduction');
        Config::$isSanitized = config('services.midtrans.isSanitized');
        Config::$is3ds = config('services.midtrans.is3ds');

        $orderId = 'RESTO-' . uniqid();

        $params = [
            'transaction_details' => [
                'order_id' => $orderId,
                'gross_amount' => (int)$totalPrice,
            ],
            'customer_details' => [
                'first_name' => Auth::user()->name,
                'email' => Auth::user()->email,
            ],
            'item_details' => $itemDetails,
        ];

        try {
            $snapToken = Snap::getSnapToken($params);

            $dbOrderId = DB::transaction(function () use ($itemsToProcess, $totalPrice, $orderId, $hotelId) {
                $order = RestaurantOrder::create([
                    'hotel_id' => $hotelId,
                    'guest_id' => Auth::id(),
                    'total_price' => $totalPrice,
                    'status' => 'pending',
                    'order_id_midtrans' => $orderId,
                ]);

                foreach ($itemsToProcess as $item) {
                    RestaurantOrderDetail::create([
                        'restaurant_order_id' => $order->id,
                        'restaurant_menu_id' => $item['menu_id'],
                        'quantity' => $item['quantity'],
                        'price' => $item['price'],
                    ]);
                }
                return $order->id;
            });

            return view('restaurant.checkout', [
                'snapToken' => $snapToken,
                'totalPrice' => $totalPrice,
                'items' => $itemsToProcess,
                'orderId' => $orderId,
                'dbOrderId' => $dbOrderId
            ]);

        } catch (\Exception $e) {
            return back()->withErrors(['message' => 'Gagal memproses pembayaran: ' . $e->getMessage()]);
        }
    }

    public function confirm(Request $request)
    {
        // Gunakan eager loading 'guest' agar bisa ambil email user tanpa Auth::user()
        $order = RestaurantOrder::with('guest')->where('order_id_midtrans', $request->order_id)->first();
        
        if ($order) {
            // Update status ke success
            $order->update(['status' => 'success']);

            try {
                // Pastikan email diambil dari relasi data order
                $userEmail = $order->guest->email ?? null;

                if ($userEmail) {
                    Mail::to($userEmail)->send(new RestaurantReceiptMail($order));
                }
            } catch (\Exception $e) {
                // Jika email gagal, jangan gagalkan respons OK agar user tetap bisa redirect ke halaman sukses
                Log::error("Gagal mengirim email struk: " . $e->getMessage());
            }

            return response()->json(['status' => 'ok']);
        }

        return response()->json(['status' => 'error'], 404);
    }
}