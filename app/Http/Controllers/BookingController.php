<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use App\Models\Booking;

class BookingController extends Controller
{
    public function store(Request $request)
    {
        // kalau belum login → paksa login
        if (!Auth::check()) {
            return redirect('/login')->with('error', 'Silakan login dulu!');
        }

        // validasi
        $request->validate([
            'tanggal' => 'required',
            'jam' => 'required',
            'kolam_id' => 'required'
        ]);

        // simpan data
        Booking::create([
            'nama' => Auth::user()->name,
            'tanggal' => $request->tanggal,
            'jam' => $request->jam,
            'kolam_id' => $request->kolam_id,
            'user_id' => Auth::id()
        ]);

        return redirect('/my-booking')->with('success', 'Booking berhasil!');
    }

    public function myBooking()
    {
        $bookings = Booking::with('kolam')
            ->where('user_id', Auth::id())
            ->get();

        return view('my_booking', compact('bookings'));
    }
}   