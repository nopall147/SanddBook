<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\RoomType;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Midtrans\Config;
use Midtrans\Snap;
// Tambahkan library PDF dan Mail di sini
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Mail;

class BookingController extends Controller
{
    public function store(Request $request)
    {
        // 1. Validasi Input
        $request->validate([
            'room_id' => 'required|exists:room_types,id',
            'check_in' => 'required|date|after_or_equal:today',
            'check_out' => 'required|date|after:check_in',
            'booking_option' => 'required|in:room_only,breakfast',
            'phone_number' => 'required|numeric',
        ]);

        $room = RoomType::findOrFail($request->room_id);

        // 2. Kalkulasi Harga
        $checkIn = new \DateTime($request->check_in);
        $checkOut = new \DateTime($request->check_out);
        $nights = $checkIn->diff($checkOut)->days ?: 1;
        
        $pricePerNight = ($request->booking_option === 'breakfast') 
            ? ($room->price + $room->price_breakfast) 
            : $room->price;

        $totalPrice = $pricePerNight * $nights;

        // 3. Konfigurasi Midtrans
        Config::$serverKey = config('services.midtrans.serverKey');
        Config::$isProduction = config('services.midtrans.isProduction');
        Config::$isSanitized = config('services.midtrans.isSanitized');
        Config::$is3ds = config('services.midtrans.is3ds');

        // 4. Parameter Transaksi
        $params = [
            'transaction_details' => [
                'order_id' => 'DRG-' . uniqid(),
                'gross_amount' => (int)$totalPrice,
            ],
            'customer_details' => [
                'first_name' => Auth::user()->name,
                'email' => Auth::user()->email,
                'phone' => $request->phone_number,
            ],
            'item_details' => [
                [
                    'id' => $room->id,
                    'price' => (int)$pricePerNight,
                    'quantity' => (int)$nights,
                    'name' => substr($room->property_name, 0, 45),
                ]
            ],
            'enabled_payments' => ['qris', 'bank_transfer', 'gopay'],
        ];

        try {
            $snapToken = Snap::getSnapToken($params);

            return view('bookings.checkout', [
                'room' => $room,
                'check_in' => $request->check_in,
                'check_out' => $request->check_out,
                'booking_option' => $request->booking_option,
                'total_price' => $totalPrice,
                'nights' => $nights,
                'phone_number' => $request->phone_number,
                'snapToken' => $snapToken
            ]);
        } catch (\Exception $e) {
            dd("Gagal membuat Snap Token: " . $e->getMessage());
        }
    }

    /**
     * Langkah 2: Menyimpan data, Generate PDF, dan Kirim Email
     */
    public function confirm(Request $request)
    {
        try {
            // 1. Simpan ke Database (Sesuaikan dengan kolom DB Anda)
            $booking = Booking::create([
                'user_id'        => Auth::id(), 
                'room_type_id'   => $request->room_id, 
                'check_in'       => $request->check_in,
                'check_out'      => $request->check_out,
                'position'       => $request->booking_option, 
                'total_price'    => $request->total_price,
                'phone_number'   => $request->phone_number, 
                'status'         => 'success', 
            ]);

            // 2. Siapkan Data untuk Email & PDF
            $data = [
                'booking' => $booking,
                'user'    => Auth::user(),
                'room'    => RoomType::find($request->room_id),
            ];

            // 3. Generate PDF dari View
            // Pastikan Anda sudah membuat file resources/views/emails/invoice_pdf.blade.php
            $pdf = Pdf::loadView('emails.invoice_pdf', $data);

            // 4. Kirim Email dengan Lampiran PDF
            $userEmail = Auth::user()->email;
            Mail::send('emails.invoice_notif', $data, function($message) use ($userEmail, $pdf) {
                $message->to($userEmail)
                        ->subject('Struk Pembayaran Hotel - drgHotel')
                        ->attachData($pdf->output(), "Struk-Booking-drgHotel.pdf");
            });

            // 5. Tampilkan Halaman Sukses
            // Pastikan Anda sudah membuat file resources/views/bookings/success.blade.php
            return view('bookings.success', compact('booking'));

        } catch (\Exception $e) {
            dd("Gagal memproses pesanan: " . $e->getMessage());
        }
    }
}