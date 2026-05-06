<?php

namespace App\Http\Controllers;
use App\Models\Booking;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class BookingController extends Controller
{
    public function index()
{
    $bookings = \App\Models\Booking::latest()->get();
    // dd($bookings);
    return view('admin.bookings', compact('bookings'));
    
}
public function store(Request $request)
{

    $kode = 'BOOK-' . strtoupper(Str::random(6));

    Booking::create([
        'nama' => $request->nama,
        'whatsapp' => $request->whatsapp,
        'layanan' => $request->layanan,
        'deadline' => $request->deadline,
        'brief' => $request->brief,
        'kode_booking' => $kode,
        'status' => 'Pending'
    ]);

    return redirect('/booking/'.$kode);
}

public function show($kode)
{
    $booking = \App\Models\Booking::where('kode_booking', $kode)->firstOrFail();
    return view('booking-detail', compact('booking'));
}

public function update(Request $request, $id)
{
    $booking = \App\Models\Booking::findOrFail($id);

    $booking->status = $request->status;
    $booking->harga = $request->harga;
    $booking->qr_pembayaran = $request->qr_pembayaran;
    $booking->link_desain = $request->link_desain;
    $booking->status_pembayaran = $request->payment_status;
    $booking->revision_limit = $request->revision_limit;
    
    if ($booking->status_pembayaran == 50) {
        $payment = $booking->harga * 50 / 100;
    } else if ($booking->status_pembayaran == 75) {
        $payment = $booking->harga * 75 / 100;
    } else if ($booking->status_pembayaran == 85) {
        $payment = $booking->harga * 85 / 100;
    } else if ($booking->status_pembayaran == "PAID") {
        $payment = $booking->harga;
    } else {
        $payment = 0;
    }
    $booking->total_dibayar = $payment;

    $booking->save();

    return redirect()->back()->with('success', 'Booking berhasil diupdate!');
}

public function cek(Request $request)
{
    $booking = null;

    if ($request->kode) {
        $booking = \App\Models\Booking::where('kode_booking', $request->kode)->first();
    }

    return view('cek-booking', compact('booking'));
}
}
