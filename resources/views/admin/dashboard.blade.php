@extends('layouts.app')

@push('styles')
<style>
    /* 1. Header Admin Custom */
    .admin-header {
        height: 35vh; /* Sedikit lebih kecil dari halaman user */
        background: linear-gradient(rgba(0,0,0,0.6), rgba(0,0,0,0.6)),
                    url('https://images.unsplash.com/photo-1703782997454-8eb0d4d94e9c?q') center/cover;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        color: white;
        margin-top: 80px;
        text-align: center;
    }

    /* 2. Statistik Cards */
    .stat-card {
        background: white;
        border: none;
        border-radius: 10px;
        padding: 25px;
        box-shadow: 0 5px 15px rgba(0,0,0,0.08);
        transition: transform 0.3s ease;
        border-left: 5px solid var(--primary-color); /* Aksen Hijau */
        height: 100%;
        display: flex;
        flex-direction: column;
        justify-content: center;
    }

    .stat-card:hover {
        transform: translateY(-5px);
    }

    .stat-title {
        color: #888;
        font-size: 0.9rem;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 1px;
        margin-bottom: 10px;
    }

    .stat-value {
        font-size: 2.5rem;
        font-weight: 700;
        color: var(--secondary-color); /* Hijau Gelap */
        margin: 0;
    }

    /* Ikon di kartu statistik (Opsional) */
    .stat-icon {
        font-size: 2rem;
        color: #ddd;
        position: absolute;
        right: 20px;
        top: 20px;
    }

    /* 3. Tabel Custom (Sama dengan History User) */
    .admin-content {
        padding: 50px 20px;
        max-width: 1200px;
        margin: 0 auto;
        margin-top: -50px; /* Efek overlap ke atas header */
        position: relative;
        z-index: 2;
    }

    .table-container {
        background: white;
        border-radius: 10px;
        padding: 20px;
        box-shadow: 0 5px 20px rgba(0,0,0,0.1);
    }

    .custom-table thead {
        background-color: var(--primary-color);
        color: white;
    }

    .custom-table th {
        padding: 15px;
        font-weight: 600;
        border: none;
    }

    .custom-table td {
        padding: 15px;
        vertical-align: middle;
        border-bottom: 1px solid #f0f0f0;
    }

    .section-title {
        margin-bottom: 20px;
        font-size: 1.5rem;
        color: #333;
        font-weight: bold;
        border-left: 5px solid var(--secondary-color);
        padding-left: 15px;
    }
</style>
@endpush

@section('content')

<header class="admin-header">
    <div data-aos="fade-down">
        <h1 style="font-size: 2.5rem; margin-bottom: 10px;">Dashboard Admin</h1>
        <p style="font-size: 1.1rem; opacity: 0.9;">Kelola aktivitas website, user, dan booking dengan mudah</p>
    </div>
</header>

<div class="admin-content">

    <div class="row mb-5" data-aos="fade-up">
        <div class="col-md-3 mb-3">
            <div class="stat-card">
                <i class="fas fa-users stat-icon"></i>
                <h6 class="stat-title">Total User</h6>
                <h2 class="stat-value">{{ $totalUsers }}</h2>
            </div>
        </div>
        <div class="col-md-3 mb-3">
            <div class="stat-card" style="border-left-color: #537D5D;">
                <i class="fas fa-bookmark stat-icon"></i>
                <h6 class="stat-title">Total Booking</h6>
                <h2 class="stat-value">{{ $totalBookings }}</h2>
            </div>
        </div>
        <div class="col-md-3 mb-3">
            <div class="stat-card" style="border-left-color: #f6c23e;">
                <i class="fas fa-clock stat-icon"></i>
                <h6 class="stat-title">Menunggu Konfirmasi</h6>
                <h2 class="stat-value" style="color: #f6c23e;">{{ $pendingBookings }}</h2>
            </div>
        </div>
        <div class="col-md-3 mb-3">
            <div class="stat-card" style="border-left-color: #36b9cc;">
                <i class="fas fa-wallet stat-icon"></i>
                <h6 class="stat-title">Estimasi Pendapatan</h6>
                <h3 class="stat-value" style="color: #36b9cc; font-size: 1.8rem;">Rp {{ number_format($revenue, 0, ',', '.') }}</h3>
            </div>
        </div>
    </div>

    <div class="table-container" data-aos="fade-up">
        <h5 class="section-title">Daftar Booking Masuk</h5>

        <div class="table-responsive">
            <table class="table table-hover align-middle custom-table">
                <thead>
                    <tr>
                        <th>Pelanggan</th>
                        <th>Kamar Info</th>
                        <th>Tanggal</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($bookings as $booking)
                    <tr>
                        <td>
                            <div class="d-flex align-items-center">
                                <div style="width: 40px; height: 40px; background: #eee; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin-right: 10px; color: #888;">
                                    <i class="fas fa-user"></i>
                                </div>
                                <div>
                                    <strong style="color: #333;">{{ $booking->user->name }}</strong><br>
                                    <small class="text-muted">{{ $booking->user->email }}</small>
                                </div>
                            </div>
                        </td>
                        <td>
                            <span style="color: var(--secondary-color); font-weight: bold;">{{ $booking->room->name }}</span> <br>
                            <small class="text-muted">
                                Rp {{ number_format($booking->room->price, 0, ',', '.') }}
                            </small>
                        </td>
                        <td>
                            <small class="d-block text-muted">In: {{ date('d M Y', strtotime($booking->check_in)) }}</small>
                            <small class="d-block text-muted">Out: {{ date('d M Y', strtotime($booking->check_out)) }}</small>
                        </td>
                        <td>
                            @if($booking->status == 'pending')
                                <span class="badge rounded-pill bg-warning text-dark px-3 py-2">Pending</span>
                            @elseif($booking->status == 'confirmed')
                                <span class="badge rounded-pill bg-success px-3 py-2">Confirmed</span>
                            @else
                                <span class="badge rounded-pill bg-danger px-3 py-2">Cancelled</span>
                            @endif
                        </td>
                        <td>
                            <div class="d-flex gap-2">
                                @if($booking->status == 'pending')
                                    <form action="{{ route('admin.booking.update', $booking->id) }}" method="POST">
                                        @csrf
                                        @method('PATCH')
                                        <input type="hidden" name="status" value="confirmed">
                                        <button type="submit" class="btn btn-sm btn-success shadow-sm" onclick="return confirm('Terima booking ini?')" title="Terima">
                                            <i class="fas fa-check"></i>
                                        </button>
                                    </form>

                                    <form action="{{ route('admin.booking.update', $booking->id) }}" method="POST">
                                        @csrf
                                        @method('PATCH')
                                        <input type="hidden" name="status" value="cancelled">
                                        <button type="submit" class="btn btn-sm btn-warning shadow-sm" onclick="return confirm('Tolak booking ini?')" title="Tolak">
                                            <i class="fas fa-times"></i>
                                        </button>
                                    </form>
                                @endif

                                <form action="{{ route('admin.booking.destroy', $booking->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus data ini selamanya?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger shadow-sm" title="Hapus Permanen">
                                        <i class="fas fa-trash-alt"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="text-center py-5">
                            <i class="fas fa-inbox fa-3x text-muted mb-3"></i>
                            <p class="text-muted">Belum ada data booking yang masuk.</p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
