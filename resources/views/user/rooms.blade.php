@extends('layouts.app')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/rooms.css') }}">
@endpush

@section('content')
    <header class="room-header">
        <h1 style="font-size: 3rem; text-shadow: 2px 2px 4px rgba(0,0,0,0.5);">RexStay Room</h1>
    </header>

    <section class="room-listings">
        @foreach($rooms as $index => $room)

        @php
            // Daftar gambar yang akan diputar
            $gambarList = [
                asset('asset/room-1.jpg'),
                asset('asset/room-2.jpg'),
                asset('asset/room-3.jpg')
            ];

            // Pilih gambar berdasarkan urutan (0, 1, 2, 0, 1, ...)
            $gambarUtama = $gambarList[$index % count($gambarList)];
        @endphp

        <div class="room-detail" data-aos="fade-up">
            <div class="room-images">
                <img src="{{ $gambarUtama }}" alt="{{ $room->name }}">

                <div class="room-gallery">
                    <img src="https://images.unsplash.com/photo-1582719478250-c89cae4dc85b" alt="Detail">
                    <img src="https://images.unsplash.com/photo-1545158535-c3f7168c28b6" alt="Detail">
                    <img src="https://images.unsplash.com/photo-1581459626356-626091fe5ded" alt="Detail">
                </div>
            </div>

            <div class="room-info">
                <h2>{{ $room->name }}</h2>
                <div class="room-price">Rp {{ number_format($room->price, 0, ',', '.') }} / night</div>

                <div class="room-features">
                    <span><i class="fas fa-bed"></i> King Bed</span>
                    <span><i class="fas fa-user-friends"></i> 2-4 Orang</span>
                    <span><i class="fas fa-wifi"></i> Free WiFi</span>
                    <span><i class="fas fa-expand-arrows-alt"></i> Luas</span>
                </div>

                <p class="room-description">
                    {{ $room->description }}
                </p>

                @auth
                    <button type="button" class="book-now"
                            data-bs-toggle="modal"
                            data-bs-target="#bookingModal"
                            onclick="setBookingData({{ $room->id }}, '{{ $room->name }}', {{ $room->price }})">
                        Book Now
                    </button>
                @else
                    <a href="{{ route('login') }}"><button class="book-now">Login to Book</button></a>
                @endauth
            </div>
        </div>
        @endforeach
    </section>

    @auth
    <div class="modal fade" id="bookingModal" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" style="color: black">Booking: <span id="modalRoomName"></span></h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form action="{{ route('book.room') }}" method="POST">
                    @csrf
                    <div class="modal-body">
                        <input type="hidden" name="room_id" id="modalRoomId">
                        <div class="mb-3">
                            <label class="form-label text-dark">Tanggal Check-In</label>
                            <input type="date" name="check_in" class="form-control" required min="{{ date('Y-m-d') }}">
                        </div>
                        <div class="mb-3">
                            <label class="form-label text-dark">Tanggal Check-Out</label>
                            <input type="date" name="check_out" class="form-control" required min="{{ date('Y-m-d', strtotime('+1 day')) }}">
                        </div>
                        <div class="alert alert-info">Harga: <strong>Rp <span id="modalRoomPrice"></span></strong></div>
                    </div>
                    <div class="modal-footer">
                        <button type="submit" class="btn btn-primary" style="background-color: var(--primary-color); border:none;">Konfirmasi</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        function setBookingData(id, name, price) {
            document.getElementById('modalRoomId').value = id;
            document.getElementById('modalRoomName').innerText = name;
            document.getElementById('modalRoomPrice').innerText = new Intl.NumberFormat('id-ID').format(price);
        }
    </script>
    @endauth
@endsection
