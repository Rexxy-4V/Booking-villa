<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\User;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function dashboard()
    {
        // 1. Ambil Statistik
        $totalUsers = User::where('role', 'user')->count();
        $totalBookings = Booking::count();
        $pendingBookings = Booking::where('status', 'pending')->count();

        // Hitung estimasi pendapatan (hanya dari booking yang sudah confirm)
        $revenue = Booking::where('status', 'confirmed')
                    ->join('rooms', 'bookings.room_id', '=', 'rooms.id')
                    ->sum('rooms.price');

        // 2. Ambil Data Booking Terbaru (dengan Relasi User & Room)
        $bookings = Booking::with(['user', 'room'])->latest()->get();

        return view('admin.dashboard', compact(
            'totalUsers',
            'totalBookings',
            'pendingBookings',
            'revenue',
            'bookings'
        ));
    }

    // Fungsi untuk Update Status (Approve/Reject)
    public function updateStatus(Request $request, $id)
    {
        $booking = Booking::findOrFail($id);

        $request->validate([
            'status' => 'required|in:confirmed,cancelled'
        ]);

        $booking->update([
            'status' => $request->status
        ]);

        return redirect()->back()->with('success', 'Status booking berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $booking = Booking::findOrFail($id);

        // Hapus data
        $booking->delete();

        return redirect()->back()->with('success', 'Data booking berhasil dihapus permanen.');
    }
}
