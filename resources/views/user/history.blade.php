@extends('layouts.app')

@push('styles')
<style>
    /* Custom Style untuk menyesuaikan Tabel dengan Tema RexStay */
    .history-header {
        height: 40vh;
        background: linear-gradient(rgba(0,0,0,0.5), rgba(0,0,0,0.5)),
                    url('{{ asset('asset/sun.jpg') }}') center/cover;
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        margin-top: 80px; /* Jarak dari navbar fixed */
    }

    .history-content {
        padding: 60px 20px;
        max-width: 1200px;
        margin: 0 auto;
    }

    .custom-table {
        background: white;
        border-radius: 10px;
        overflow: hidden;
        box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        width: 100%;
        border-collapse: collapse;
    }

    .custom-table thead {
        background-color: var(--primary-color);
        color: white;
    }

    .custom-table th, .custom-table td {
        padding: 15px;
        text-align: left;
        border-bottom: 1px solid #eee;
    }

    .custom-table th {
        font-weight: 600;
        text-transform: uppercase;
        font-size: 0.9rem;
        letter-spacing: 1px;
    }

    /* Badge Status Custom */
    .status-badge {
        padding: 6px 12px;
        border-radius: 20px;
        font-size: 0.85rem;
        font-weight: 500;
        display: inline-block;
    }

    .status-pending { background-color: #fff3cd; color: #856404; }
    .status-confirmed { background-color: #d4edda; color: #155724; }
    .status-cancelled { background-color: #f8d7da; color: #721c24; }

    /* Empty State */
    .empty-state {
        text-align: center;
        padding: 50px;
        background: white;
        border-radius: 10px;
        box-shadow: 0 5px 15px rgba(0,0,0,0.1);
    }

    .btn-custom {
        background-color: var(--primary-color);
        color: white;
        padding: 10px 25px;
        border-radius: 5px;
        border: none;
        transition: 0.3s;
        display: inline-block;
        margin-top: 15px;
    }

    .btn-custom:hover {
        background-color: var(--secondary-color);
        color: white;
    }
</style>
@endpush

@section('content')

    <header class="history-header">
        <div data-aos="fade-up">
            <h1 style="font-size: 3em; text-align: center; margin: 0;">Riwayat Booking</h1>
            <p style="text-align: center; font-size: 1.2em; margin-top: 10px;">Pantau status liburan impian Anda di sini</p>
        </div>
    </header>

    <section class="history-content">

        @if($bookings->isEmpty())
            <div class="empty-state" data-aos="fade-up">
                <i class="fas fa-suitcase-rolling" style="font-size: 4em; color: var(--primary-color); margin-bottom: 20px;"></i>
                <h3 style="color: #333; margin-bottom: 10px;">Belum Ada Riwayat Booking</h3>
                <p style="color: #666;">Anda belum melakukan pemesanan apapun. Mari rencanakan liburan Anda sekarang!</p>
                <a href="{{ route('rooms') }}" class="btn-custom">Cari Villa Sekarang</a>
            </div>
        @else
            <div class="table-responsive" data-aos="fade-up">
                <table class="custom-table">
                    <thead>
                        <tr class="w">
                            <th width="5%">No</th>
                            <th width="30%">Info Villa</th>
                            <th width="25%">Jadwal Menginap</th>
                            <th width="15%">Durasi</th>
                            <th width="15%">Status</th>
                            <th width="10%">Tanggal Order</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($bookings as $index => $booking)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>
                                <strong style="color: var(--secondary-color); font-size: 1.1em;">{{ $booking->room->name }}</strong><br>
                                <span style="color: #666; font-size: 0.9em;">
                                    Rp {{ number_format($booking->room->price, 0, ',', '.') }} / malam
                                </span>
                            </td>
                            <td>
                                <div style="display: flex; flex-direction: column; gap: 5px;">
                                    <span><i class="fas fa-calendar-check" style="color: var(--primary-color); width: 20px;"></i> {{ date('d M Y', strtotime($booking->check_in)) }}</span>
                                    <span><i class="fas fa-calendar-times" style="color: #666; width: 20px;"></i> {{ date('d M Y', strtotime($booking->check_out)) }}</span>
                                </div>
                            </td>
                            <td>
                                <span style="font-weight: bold; color: #555;">
                                    {{ \Carbon\Carbon::parse($booking->check_in)->diffInDays(\Carbon\Carbon::parse($booking->check_out)) }} Malam
                                </span>
                            </td>
                            <td>
                                @if($booking->status == 'pending')
                                    <span class="status-badge status-pending">Menunggu</span>
                                @elseif($booking->status == 'confirmed')
                                    <span class="status-badge status-confirmed">Disetujui</span>
                                @else
                                    <span class="status-badge status-cancelled">Dibatalkan</span>
                                @endif
                            </td>
                            <td style="color: #888; font-size: 0.9em;">
                                {{ $booking->created_at->format('d/m/Y') }}
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif

    </section>

@endsection
