@extends('layouts.app')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/fasilitas.css') }}">
    <link rel="stylesheet" href="{{ asset('css/contact.css') }}">
    <link rel="stylesheet" href="{{ asset('css/rooms.css') }}">
    <link rel="stylesheet" href="{{ asset('css/room.css') }}">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <style>
        /* Penyesuaian agar section menyatu rapi di Home */
        .fasilitas-grid,
        .contact-section {
            padding-top: 20px;
            /* Kurangi padding atas karena sudah ada judul section */
        }

        /* Mematikan background header bawaan file asli agar tidak double hero image */
        .fasilitas-header,
        .contact-header {
            display: none;
        }
    </style>
@endpush

@section('content')
    <header id="home">
        <div class="hero" data-aos="fade-up">
            <h1>Selamat Datang Di RexStay</h1>
            <p>Rasakan pengalaman RexStay yang belum pernah ada sebelumnya</p>
            <a href="#rooms"><button class="cta-button">Booking Now</button></a>
        </div>
    </header>

    <section id="rooms" data-aos="fade-up">
        <div class="section-header">
            <h2>Villa Kami</h2>
            <p>Pilihan akomodasi terbaik untuk kenyamanan Anda</p>
        </div>

        <div class="room-grid">
            @foreach ($rooms->take(3) as $index => $room)
                @php
                    // Kita siapkan 3 gambar yang sudah Anda upload sebelumnya
                    $gambarKamar = [
                        asset('asset/room-1.jpg'), // Gambar untuk kamar pertama
                        asset('asset/room-2.jpg'), // Gambar untuk kamar kedua
                        asset('asset/room-3.jpg'), // Gambar untuk kamar ketiga
                    ];

                    // Pilih gambar berdasarkan urutan loop.
                    // Jika data kamar lebih dari 3, dia akan kembali ke gambar pertama (looping).
                    $gambarSaatIni = $gambarKamar[$index % count($gambarKamar)];
                @endphp

                <div class="room-card">
                    <img src="{{ $gambarSaatIni }}" alt="{{ $room->name }}"
                        style="width: 100%; height: 200px; object-fit: cover;">

                    <h3>{{ $room->name }}</h3>
                    <p>{{ Str::limit($room->description, 50) }}</p>
                    <p style="padding: 0 20px; color: var(--primary-color); font-weight: bold;">
                        Rp {{ number_format($room->price, 0, ',', '.') }} / malam
                    </p>

                    <a href="{{ route('rooms') }}"><button>Lihat Detail</button></a>
                </div>
            @endforeach
        </div>
    </section>

    <section id="fasilitas" data-aos="fade-up" style="background-color: #fff;">
        <div class="section-header">
            <h2>Fasilitas Unggulan</h2>
            <p>Nikmati fasilitas kelas dunia selama Anda menginap</p>
        </div>

        <div class="fasilitas-grid">
            <div class="amenity-card" data-aos="fade-up">
                <i class="fas fa-swimming-pool"></i>
                <h3>Kolam Renang</h3>
                <p>Kolam renang infinity dengan pemandangan</p>
            </div>

            <div class="amenity-card" data-aos="fade-up">
                <i class="fas fa-utensils"></i>
                <h3>Fine Dining</h3>
                <p>Rasakan pengalaman kuliner terbaik</p>
            </div>

            <div class="amenity-card" data-aos="fade-up">
                <i class="fas fa-concierge-bell"></i>
                <h3>Layanan 24 Jam</h3>
                <p>Siap membantu kebutuhan Anda kapan saja</p>
            </div>
        </div>
    </section>

    <section id="contact" style="background-color: var(--background-color);">
        <div class="section-header">
            <h2>Hubungi Kami</h2>
            <p>Kami siap membantu merencanakan liburan impian Anda</p>
        </div>

        <div class="contact-section">
            <div class="contact-info" data-aos="fade-right">
                <div class="info-card">
                    <i class="fas fa-map-marker-alt"></i>
                    <h3>Lokasi</h3>
                    <p>Dieng, Wonosobo, Indonesia</p>
                </div>
                <div class="info-card">
                    <i class="fas fa-phone"></i>
                    <h3>Telepon</h3>
                    <p>0880 9765 2346</p>
                </div>
                <div class="info-card">
                    <i class="fas fa-envelope"></i>
                    <h3>Email</h3>
                    <p>RexStay@gmail.com</p>
                </div>
            </div>

            <div class="contact-form" data-aos="fade-left">
                <form id="contactForm" onsubmit="kirimKeWhatsapp(event)">
                    <div class="form-group">
                        <input type="text" id="waName" placeholder="Nama Anda" required>
                    </div>
                    <div class="form-group">
                        <input type="email" id="waEmail" placeholder="Email Anda" required>
                    </div>
                    <div class="form-group">
                        <textarea id="waMessage" placeholder="Pesan Anda" required></textarea>
                    </div>
                    <button type="submit" class="btn-primary" style="background-color: #25D366; border: none;">
                        <i class="fab fa-whatsapp"></i> Kirim WhatsApp
                    </button>
                </form>
            </div>
        </div>
    </section>

    <div class="chat-widget">
        <button class="chat-button" onclick="toggleChat()">
            <i class="fas fa-comments"></i>
        </button>

        <div class="chat-box" id="chatBox">
            <div class="chat-header">
                <h4>Live Chat</h4>
                <button onclick="toggleChat()"><i class="fas fa-times"></i></button>
            </div>
            <div class="chat-messages" id="chatMessages">
                <div class="message received">
                    <p>Halo! Ada yang bisa kami bantu hari ini?</p>
                </div>
            </div>
            <div class="chat-input">
                <input type="text" id="messageInput" placeholder="Ketik pesan...">
                <button onclick="sendMessage()"><i class="fas fa-paper-plane"></i></button>
            </div>
        </div>
    </div>
@endsection
<script>
    function kirimKeWhatsapp(e) {
        e.preventDefault(); // Mencegah form refresh halaman

        // 1. Ambil nilai dari input
        var name = document.getElementById('waName').value;
        var email = document.getElementById('waEmail').value;
        var message = document.getElementById('waMessage').value;

        // 2. Nomor WhatsApp Admin (Ganti dengan nomor Anda, awali dengan kode negara 62, tanpa + atau 0 di depan)
        var phoneNumber = "085181802625";

        // 3. Buat format pesan
        var text = "Halo Admin RexStay,%0A" +
            "Saya ingin bertanya.%0A%0A" +
            "*Nama:* " + name + "%0A" +
            "*Email:* " + email + "%0A" +
            "*Pesan:* " + message;

        // 4. Buka link WhatsApp
        var url = "https://wa.me/081235269336?" + phoneNumber + "?text=" + text;

        window.open(url, '_blank');
    }
</script>
