
<?php
include "config/database.php";
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <meta name="description"
          content="Ciremai Explore - Pemesanan paket hiking Gunung Ciremai.">

    <title>Ciremai Explore | Hiking Gunung Ciremai</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=Playfair+Display:wght@600;700&display=swap"
          rel="stylesheet">

    <link rel="stylesheet" href="assets/css/style.css">

    <style>
        .service-options {
            display: grid;
            gap: 12px;
            margin-top: 10px;
        }

        .service-option {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 13px;
            border: 1px solid var(--line);
            border-radius: 7px;
            background: #fbfcfb;
        }

        .service-option input {
            width: 17px;
            height: 17px;
            accent-color: var(--green-700);
        }

        .service-option label {
            margin: 0;
            flex: 1;
            cursor: pointer;
        }

        .price-preview {
            background: #edf5ef;
            padding: 18px;
            border-radius: 8px;
            margin-bottom: 20px;
        }

        .price-preview p {
            display: flex;
            justify-content: space-between;
            margin-bottom: 8px;
            font-size: 13px;
        }

        .price-preview strong {
            color: var(--green-800);
        }

        .video-link {
            display: inline-block;
            margin-top: 15px;
            color: var(--green-700);
            font-size: 12px;
            font-weight: 700;
        }

        .booking-summary .summary-price {
            font-size: 25px;
            font-weight: 800;
            margin-top: 12px;
        }

        @media (max-width: 700px) {
            .service-option {
                flex-wrap: wrap;
            }
        }
    </style>
</head>

<body>

<!-- NAVBAR -->
<header class="navbar">

    <a href="#home" class="logo">
        CIREMAI<span>EXPLORE</span>
    </a>

    <nav class="nav-links" id="navLinks">
        <a href="#home">Beranda</a>
        <a href="#paket">Paket</a>
        <a href="#tentang">Tentang</a>
        <a href="#pemesanan">Pemesanan</a>
        <a href="pesanan.php">Daftar Pesanan</a>
    </nav>

    <a href="#pemesanan" class="nav-button">
        Pesan Sekarang
    </a>

    <button class="menu-toggle" id="menuToggle">
        ☰
    </button>

</header>


<main>

<!-- HERO SECTION -->
<section class="hero" id="home">

    <div class="hero-content">

        <p class="eyebrow">
            EXPLORE • HIKE • EXPERIENCE
        </p>

        <h1>
            Temukan Petualangan<br>
            <span>di Gunung Ciremai</span>
        </h1>

        <p class="hero-text">
            Pesan perjalanan hiking dengan lebih mudah.
            Pilih paket, tentukan tanggal, dan siapkan diri
            untuk menikmati alam tertinggi di Jawa Barat.
        </p>

        <div class="hero-actions">

            <a href="#paket" class="btn btn-primary">
                Lihat Paket
            </a>

            <a href="#tentang" class="btn btn-outline">
                Pelajari Ciremai
            </a>

        </div>

    </div>

    <div class="hero-info">

        <div>
            <strong>3.078 MDPL</strong>
            <span>Ketinggian</span>
        </div>

        <div>
            <strong>JAWA BARAT</strong>
            <span>Lokasi</span>
        </div>

        <div>
            <strong>HIKING</strong>
            <span>Pengalaman</span>
        </div>

    </div>

</section>


<!-- PAKET HIKING -->
<section class="section" id="paket">

    <div class="section-heading">

        <p class="eyebrow">
            PILIH PERJALANANMU
        </p>

        <h2>Paket Hiking Ciremai</h2>

        <p>
            Pilih paket sesuai kebutuhan dan pengalaman
            hiking yang kamu inginkan.
        </p>

    </div>


    <div class="package-grid">

        <!-- BASIC HIKING -->
        <article class="package-card">

            <div class="package-image package-image-1">
                <span class="tag">POPULER</span>
            </div>

            <div class="package-body">

                <div class="package-title">
                    <h3>Basic Hiking</h3>
                    <span>1 Hari</span>
                </div>

                <p>
                    Cocok untuk pendaki yang ingin menikmati
                    perjalanan singkat bersama teman.
                </p>

                <ul>
                    <li>✓ Pendaftaran pendakian</li>
                    <li>✓ Briefing sebelum perjalanan</li>
                    <li>✓ Pemandu perjalanan</li>
                    <li>✓ Air mineral</li>
                </ul>

                <div class="package-footer">

                    <div>
                        <small>Mulai dari</small>
                        <strong>Rp250.000</strong>
                    </div>

                    <button class="select-package"
                            data-package="Basic Hiking">
                        Pilih
                    </button>

                </div>

                <a class="video-link"
                   href="https://www.youtube.com/results?search_query=pendakian+gunung+ciremai"
                   target="_blank" rel="noopener">
                    ▶ Lihat video promosi
                </a>

            </div>
        </article>


        <!-- CAMPING ADVENTURE -->
        <article class="package-card featured">

            <div class="package-image package-image-2">
                <span class="tag">REKOMENDASI</span>
            </div>

            <div class="package-body">

                <div class="package-title">
                    <h3>Camping Adventure</h3>
                    <span>2 Hari 1 Malam</span>
                </div>

                <p>
                    Nikmati suasana pegunungan dengan pengalaman
                    camping yang lebih lengkap.
                </p>

                <ul>
                    <li>✓ Pendaftaran pendakian</li>
                    <li>✓ Pemandu perjalanan</li>
                    <li>✓ Tenda & perlengkapan camping</li>
                    <li>✓ Air mineral & konsumsi</li>
                </ul>

                <div class="package-footer">

                    <div>
                        <small>Mulai dari</small>
                        <strong>Rp450.000</strong>
                    </div>

                    <button class="select-package"
                            data-package="Camping Adventure">
                        Pilih
                    </button>

                </div>

                <a class="video-link"
                   href="https://www.youtube.com/results?search_query=camping+gunung+ciremai"
                   target="_blank" rel="noopener">
                    ▶ Lihat video promosi
                </a>

            </div>
        </article>


        <!-- GROUP ADVENTURE -->
        <article class="package-card">

            <div class="package-image package-image-3">
                <span class="tag">GROUP</span>
            </div>

            <div class="package-body">

                <div class="package-title">
                    <h3>Group Adventure</h3>
                    <span>Custom</span>
                </div>

                <p>
                    Paket untuk organisasi, komunitas, atau
                    kelompok yang ingin hiking bersama.
                </p>

                <ul>
                    <li>✓ Minimal 5 orang</li>
                    <li>✓ Pemandu kelompok</li>
                    <li>✓ Briefing & perlengkapan dasar</li>
                    <li>✓ Harga dapat disesuaikan</li>
                </ul>

                <div class="package-footer">

                    <div>
                        <small>Mulai dari</small>
                        <strong>Rp350.000</strong>
                    </div>

                    <button class="select-package"
                            data-package="Group Adventure">
                        Pilih
                    </button>

                </div>

                <a class="video-link"
                   href="https://www.youtube.com/results?search_query=group+hiking+gunung+ciremai"
                   target="_blank" rel="noopener">
                    ▶ Lihat video promosi
                </a>

            </div>
        </article>

    </div>

</section>


<!-- TENTANG GUNUNG CIREMAI -->
<section class="about section" id="tentang">

    <div class="about-image">

        <div class="about-badge">
            <strong>3.078</strong>
            <span>MDPL</span>
        </div>

    </div>

    <div class="about-content">

        <p class="eyebrow">
            TENTANG DESTINASI
        </p>

        <h2>Gunung Ciremai</h2>

        <p>
            Gunung Ciremai merupakan gunung tertinggi di
            Jawa Barat dengan ketinggian sekitar 3.078 meter
            di atas permukaan laut.
        </p>

        <p>
            Kawasannya menawarkan hutan, jalur pendakian,
            udara sejuk, dan pemandangan alam yang menarik.
            Ciremai Explore dibuat sebagai platform pemesanan
            sederhana untuk membantu calon pendaki memilih
            paket perjalanan.
        </p>

        <div class="features">

            <div>
                <span>01</span>
                <div>
                    <strong>Praktis</strong>
                    <small>Pesan dalam satu halaman.</small>
                </div>
            </div>

            <div>
                <span>02</span>
                <div>
                    <strong>Terorganisir</strong>
                    <small>Informasi paket lebih jelas.</small>
                </div>
            </div>

            <div>
                <span>03</span>
                <div>
                    <strong>Berpetualang</strong>
                    <small>Siapkan perjalananmu.</small>
                </div>
            </div>

        </div>

    </div>

</section>


<!-- FORM PEMESANAN -->
<section class="booking section" id="pemesanan">

    <div class="section-heading">

        <p class="eyebrow">BOOKING</p>

        <h2>Pesan Perjalananmu</h2>

        <p>
            Isi data berikut untuk membuat permintaan pemesanan.
        </p>

    </div>


    <div class="booking-layout">

        <form class="booking-form"
              id="bookingForm"
              action="proses_booking.php"
              method="POST">

            <!-- IDENTITAS -->
            <div class="form-row">

                <div class="form-group">

                    <label for="nama">
                        Nama Lengkap
                    </label>

                    <input type="text"
                           id="nama"
                           name="nama"
                           placeholder="Masukkan nama"
                           maxlength="100"
                           required>

                </div>

                <div class="form-group">

                    <label for="whatsapp">
                        Nomor WhatsApp
                    </label>

                    <input type="tel"
                           id="whatsapp"
                           name="whatsapp"
                           placeholder="08xxxxxxxxxx"
                           maxlength="20"
                           required>

                </div>

            </div>


            <!-- PAKET DAN JUMLAH -->
            <div class="form-row">

                <div class="form-group">

                    <label for="paket">
                        Pilih Paket Hiking
                    </label>

                    <select id="paket"
                            name="paket"
                            required>

                        <option value="">
                            -- Pilih paket --
                        </option>

                        <option value="Basic Hiking">
                            Basic Hiking
                        </option>

                        <option value="Camping Adventure">
                            Camping Adventure
                        </option>

                        <option value="Group Adventure">
                            Group Adventure
                        </option>

                    </select>

                </div>

                <div class="form-group">

                    <label for="jumlah_peserta">
                        Jumlah Pendaki
                    </label>

                    <input type="number"
                           id="jumlah_peserta"
                           name="jumlah_peserta"
                           min="1"
                           max="20"
                           value="1"
                           required>

                </div>

            </div>


            <!-- DURASI DAN TANGGAL -->
            <div class="form-row">

                <div class="form-group">

                    <label for="durasi">
                        Waktu Perjalanan (Hari)
                    </label>

                    <input type="number"
                           id="durasi"
                           name="durasi"
                           min="1"
                           value="1"
                           required>

                </div>

                <div class="form-group">

                    <label for="tanggal">
                        Tanggal Pendakian
                    </label>

                    <input type="date"
                           id="tanggal"
                           name="tanggal"
                           required>

                </div>

            </div>


            <!-- JALUR -->
            <div class="form-group">

                <label for="jalur">
                    Jalur / Basecamp
                </label>

                <select id="jalur"
                        name="jalur"
                        required>

                    <option value="">
                        -- Pilih jalur --
                    </option>

                    <option value="Apuy">Apuy</option>
                    <option value="Linggarjati">Linggarjati</option>
                    <option value="Palutungan">Palutungan</option>

                </select>

            </div>


            <!-- PILIHAN PELAYANAN -->
            <div class="form-group">

                <label>
                    Pilih Pelayanan Paket Perjalanan
                </label>

                <div class="service-options">

                    <div class="service-option">

                        <input type="checkbox"
                               id="penginapan"
                               name="penginapan"
                               value="1"
                               class="service-check">

                        <label for="penginapan">
                            Penginapan - Rp1.000.000
                        </label>

                    </div>

                    <div class="service-option">

                        <input type="checkbox"
                               id="transportasi"
                               name="transportasi"
                               value="1"
                               class="service-check">

                        <label for="transportasi">
                            Transportasi - Rp1.200.000
                        </label>

                    </div>

                    <div class="service-option">

                        <input type="checkbox"
                               id="makanan"
                               name="makanan"
                               value="1"
                               class="service-check">

                        <label for="makanan">
                            Makanan - Rp500.000
                        </label>

                    </div>

                </div>

            </div>


            <!-- CATATAN -->
            <div class="form-group">

                <label for="catatan">
                    Catatan Tambahan
                </label>

                <textarea id="catatan"
                          name="catatan"
                          rows="4"
                          placeholder="Catatan jika diperlukan"></textarea>

            </div>


            <!-- RINGKASAN HARGA -->
            <div class="price-preview">

                <p>
                    <span>Harga pelayanan</span>
                    <strong id="hargaPaket">Rp0</strong>
                </p>

                <p>
                    <span>Durasi perjalanan</span>
                    <strong id="durasiPreview">1 hari</strong>
                </p>

                <p>
                    <span>Jumlah peserta</span>
                    <strong id="pesertaPreview">1 orang</strong>
                </p>

                <hr>

                <p style="margin-top:12px;">
                    <strong>Total Tagihan</strong>
                    <strong id="totalTagihan">Rp0</strong>
                </p>

            </div>


            <button type="submit"
                    class="btn btn-primary full">

                Kirim Permintaan Pemesanan

            </button>

        </form>


        <!-- INFORMASI -->
        <aside class="booking-summary">

            <span class="summary-icon">▲</span>

            <h3>Siap Mendaki?</h3>

            <p>
                Pastikan kondisi fisik, perlengkapan,
                dan informasi jalur sudah kamu persiapkan
                sebelum melakukan pendakian.
            </p>

            <div class="summary-line"></div>

            <p class="small">
                Pilih pelayanan sesuai kebutuhan perjalananmu.
                Sistem akan menghitung total tagihan secara otomatis.
            </p>

        </aside>

    </div>

</section>

</main>


<!-- FOOTER -->
<footer>

    <div>
        <a href="#home" class="logo">
            CIREMAI<span>EXPLORE</span>
        </a>

        <p>
            Temukan pengalaman pendakian Gunung Ciremai.
        </p>
    </div>

    <div class="footer-links">

        <a href="#home">Beranda</a>
        <a href="#paket">Paket</a>
        <a href="#tentang">Tentang</a>
        <a href="#pemesanan">Pemesanan</a>

    </div>

    <p class="copyright">
        © 2026 Ciremai Explore. All Rights Reserved.
    </p>

</footer>


<!-- JAVASCRIPT -->
<script>

// MENU NAVIGASI
const menuToggle = document.getElementById("menuToggle");
const navLinks = document.getElementById("navLinks");

menuToggle.addEventListener("click", function () {
    navLinks.classList.toggle("show");
});

document.querySelectorAll(".nav-links a").forEach(function(link) {
    link.addEventListener("click", function() {
        navLinks.classList.remove("show");
    });
});


// MEMILIH PAKET
const packageSelect = document.getElementById("paket");

document.querySelectorAll(".select-package").forEach(function(button) {

    button.addEventListener("click", function() {

        packageSelect.value = button.dataset.package;

        document.getElementById("pemesanan")
            .scrollIntoView({ behavior: "smooth" });

    });

});


// ELEMEN FORM
const durasi = document.getElementById("durasi");
const jumlah = document.getElementById("jumlah_peserta");

const penginapan = document.getElementById("penginapan");
const transportasi = document.getElementById("transportasi");
const makanan = document.getElementById("makanan");

const hargaPaket = document.getElementById("hargaPaket");
const totalTagihan = document.getElementById("totalTagihan");


// FORMAT RUPIAH
function formatRupiah(angka) {

    return new Intl.NumberFormat("id-ID", {
        style: "currency",
        currency: "IDR",
        maximumFractionDigits: 0
    }).format(angka);

}


// MENGHITUNG HARGA
function hitungHarga() {

    let harga = 0;

    if (penginapan.checked) {
        harga += 1000000;
    }

    if (transportasi.checked) {
        harga += 1200000;
    }

    if (makanan.checked) {
        harga += 500000;
    }

    let hari = Number(durasi.value) || 0;
    let peserta = Number(jumlah.value) || 0;

    let total = harga * hari * peserta;

    hargaPaket.textContent = formatRupiah(harga);

    totalTagihan.textContent = formatRupiah(total);

    document.getElementById("durasiPreview").textContent =
        hari + " hari";

    document.getElementById("pesertaPreview").textContent =
        peserta + " orang";

}


// UPDATE PERHITUNGAN
durasi.addEventListener("input", hitungHarga);
jumlah.addEventListener("input", hitungHarga);

penginapan.addEventListener("change", hitungHarga);
transportasi.addEventListener("change", hitungHarga);
makanan.addEventListener("change", hitungHarga);


// VALIDASI FORM
const form = document.getElementById("bookingForm");

form.addEventListener("submit", function(event) {

    const layananDipilih =
        penginapan.checked ||
        transportasi.checked ||
        makanan.checked;

    if (!layananDipilih) {

        event.preventDefault();

        alert("Silakan pilih minimal satu pelayanan perjalanan.");

        return;
    }

    if (Number(durasi.value) < 1 ||
        Number(jumlah.value) < 1) {

        event.preventDefault();

        alert("Durasi dan jumlah peserta harus minimal 1.");

        return;
    }

});


// TANGGAL MINIMAL HARI INI
const today = new Date();

const localDate = new Date(
    today.getTime() - today.getTimezoneOffset() * 60000
).toISOString().split("T")[0];

document.getElementById("tanggal").min = localDate;


// PERHITUNGAN AWAL
hitungHarga();

</script>

</body>
</html>
