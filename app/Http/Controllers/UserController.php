<?php

namespace App\Http\Controllers;

use App\Models\Room;
use App\Models\Booking;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use App\Mail\ContactMail;

class UserController extends Controller
{
    // Halaman Utama (Home)
    public function index()
    {
        // Mengambil semua kamar yang tersedia
        $rooms = Room::where('is_available', true)->get();
        return view('home', compact('rooms'));
    }

    // --- TAMBAHKAN INI (Method yang Hilang) ---
    public function rooms()
    {
        // Halaman khusus daftar lengkap kamar (Detail Rooms)
        $rooms = Room::where('is_available', true)->get();
        return view('user.rooms', compact('rooms'));
    }
    // ------------------------------------------

    // Proses Booking
    public function storeBooking(Request $request)
    {
        $request->validate([
            'room_id' => 'required|exists:rooms,id',
            'check_in' => 'required|date|after_or_equal:today',
            'check_out' => 'required|date|after:check_in',
        ]);

        Booking::create([
            'user_id' => Auth::id(),
            'room_id' => $request->room_id,
            'check_in' => $request->check_in,
            'check_out' => $request->check_out,
            'status' => 'pending'
        ]);

        return redirect()->route('my-bookings')->with('success', 'Booking berhasil dibuat! Menunggu konfirmasi admin.');
    }

    // Halaman Riwayat Booking
    public function history()
    {
        $bookings = Booking::where('user_id', Auth::id())
            ->with('room')
            ->latest()
            ->get();

        return view('user.history', compact('bookings'));
    }
}
