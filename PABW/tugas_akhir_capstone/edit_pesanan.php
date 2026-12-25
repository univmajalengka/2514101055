
<?php

require_once "config/database.php";

// ========================================
// 1. MENGAMBIL ID PEMESANAN
// ========================================

$id = (int) ($_GET["id"] ?? 0);

if ($id <= 0) {
    die("ID pemesanan tidak valid.");
}

// ========================================
// 2. MENGAMBIL DATA DARI DATABASE
// ========================================

$query = "SELECT * FROM pemesanan WHERE id = ?";
$stmt = mysqli_prepare($conn, $query);

mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);
$data = mysqli_fetch_assoc($result);

mysqli_stmt_close($stmt);

if (!$data) {
    die("Data pemesanan tidak ditemukan.");
}

// ========================================
// 3. DAFTAR HARGA PAKET DAN PELAYANAN
// ========================================

$daftarPaket = [
    "Basic Hiking" => 250000,
    "Camping Adventure" => 450000,
    "Group Adventure" => 350000
];

$hargaPenginapan = 1000000;
$hargaTransportasi = 1200000;
$hargaMakanan = 500000;

?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Edit Pemesanan | Ciremai Explore</title>

    <link rel="stylesheet" href="assets/css/style.css">

    <style>

        .edit-section {
            padding: 120px 7% 70px;
            background: #f5f7f2;
            min-height: 100vh;
        }

        .edit-container {
            max-width: 750px;
            margin: auto;
            background: white;
            padding: 35px;
            border-radius: 15px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.05);
        }

        .edit-container h1 {
            color: #1b4332;
            margin-bottom: 10px;
        }

        .edit-container p {
            color: #777;
            margin-bottom: 25px;
        }

        .edit-form .form-group {
            margin-bottom: 18px;
        }

        .edit-form label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
            color: #333;
        }

        .edit-form input,
        .edit-form select,
        .edit-form textarea {
            width: 100%;
            padding: 12px;
            border: 1px solid #ddd;
            border-radius: 7px;
            font-size: 14px;
            font-family: inherit;
        }

        .edit-form textarea {
            resize: vertical;
        }

        .edit-services {
            display: grid;
            gap: 12px;
            margin-bottom: 20px;
        }

        .edit-services label {
            display: flex;
            align-items: center;
            gap: 10px;
            font-weight: normal;
        }

        .edit-services input {
            width: auto;
        }

        .edit-price {
            background: #edf6f0;
            padding: 18px;
            border-radius: 8px;
            margin-bottom: 20px;
        }

        .edit-price strong {
            color: #1b4332;
            font-size: 22px;
        }

        .edit-actions {
            display: flex;
            gap: 12px;
            flex-wrap: wrap;
        }

        .edit-submit,
        .edit-cancel {
            padding: 12px 20px;
            border: none;
            border-radius: 7px;
            text-decoration: none;
            cursor: pointer;
            font-size: 14px;
        }

        .edit-submit {
            background: #2d6a4f;
            color: white;
        }

        .edit-cancel {
            background: #ddd;
            color: #333;
        }

        @media (max-width: 600px) {
            .edit-section {
                padding: 100px 4% 40px;
            }

            .edit-container {
                padding: 22px;
            }
        }

    </style>

</head>

<body>

    <section class="edit-section">

        <div class="edit-container">

            <h1>Edit Pemesanan</h1>

            <p>
                Perbarui informasi pemesanan pendakian Gunung Ciremai.
            </p>

            <form
                action="proses_edit.php"
                method="POST"
                class="edit-form"
                id="editForm"
            >

                <input
                    type="hidden"
                    name="id"
                    value="<?= (int) $data["id"]; ?>"
                >

                <div class="form-group">
                    <label>Nama Lengkap</label>

                    <input
                        type="text"
                        name="nama"
                        value="<?= htmlspecialchars($data["nama"]); ?>"
                        required
                    >
                </div>

                <div class="form-group">
                    <label>Nomor WhatsApp</label>

                    <input
                        type="text"
                        name="whatsapp"
                        value="<?= htmlspecialchars($data["whatsapp"]); ?>"
                        required
                    >
                </div>

                <div class="form-group">
                    <label>Pilih Paket</label>

                    <select name="paket" required>

                        <?php foreach ($daftarPaket as $namaPaket => $harga): ?>

                            <option
                                value="<?= htmlspecialchars($namaPaket); ?>"
                                <?= $data["paket"] === $namaPaket ? "selected" : ""; ?>
                            >
                                <?= htmlspecialchars($namaPaket); ?>
                            </option>

                        <?php endforeach; ?>

                    </select>
                </div>

                <div class="form-group">
                    <label>Durasi Pendakian (Hari)</label>

                    <input
                        type="number"
                        name="durasi"
                        id="durasi"
                        min="1"
                        value="<?= (int) $data["durasi"]; ?>"
                        required
                    >
                </div>

                <div class="form-group">
                    <label>Jumlah Pendaki</label>

                    <input
                        type="number"
                        name="jumlah_peserta"
                        id="jumlah_peserta"
                        min="1"
                        value="<?= (int) $data["jumlah_peserta"]; ?>"
                        required
                    >
                </div>

                <div class="form-group">

                    <label>Pilih Pelayanan</label>

                    <div class="edit-services">

                        <label>
                            <input
                                type="checkbox"
                                name="penginapan"
                                id="penginapan"
                                <?= $data["penginapan"] ? "checked" : ""; ?>
                            >
                            Penginapan - Rp1.000.000
                        </label>

                        <label>
                            <input
                                type="checkbox"
                                name="transportasi"
                                id="transportasi"
                                <?= $data["transportasi"] ? "checked" : ""; ?>
                            >
                            Transportasi - Rp1.200.000
                        </label>

                        <label>
                            <input
                                type="checkbox"
                                name="makanan"
                                id="makanan"
                                <?= $data["makanan"] ? "checked" : ""; ?>
                            >
                            Makanan - Rp500.000
                        </label>

                    </div>

                </div>

                <div class="form-group">
                    <label>Tanggal Pendakian</label>

                    <input
                        type="date"
                        name="tanggal"
                        min="<?= date("Y-m-d"); ?>"
                        value="<?= htmlspecialchars($data["tanggal"]); ?>"
                        required
                    >
                </div>

                <div class="form-group">
                    <label>Jalur Pendakian</label>

                    <select name="jalur" required>

                        <?php
                        $jalurList = ["Apuy", "Linggarjati", "Palutungan"];
                        ?>

                        <?php foreach ($jalurList as $jalur): ?>

                            <option
                                value="<?= $jalur; ?>"
                                <?= $data["jalur"] === $jalur ? "selected" : ""; ?>
                            >
                                <?= $jalur; ?>
                            </option>

                        <?php endforeach; ?>

                    </select>
                </div>

                <div class="form-group">
                    <label>Catatan Tambahan</label>

                    <textarea
                        name="catatan"
                        rows="4"
                    ><?= htmlspecialchars($data["catatan"] ?? ""); ?></textarea>
                </div>

                <div class="edit-price">

                    <p>Perkiraan Total Tagihan</p>

                    <strong id="totalHarga">Rp0</strong>

                </div>

                <div class="edit-actions">

                    <button type="submit" class="edit-submit">
                        Simpan Perubahan
                    </button>

                    <a href="pesanan.php" class="edit-cancel">
                        Kembali
                    </a>

                </div>

            </form>

        </div>

    </section>

    <script>

        const durasi = document.getElementById("durasi");
        const peserta = document.getElementById("jumlah_peserta");

        const penginapan = document.getElementById("penginapan");
        const transportasi = document.getElementById("transportasi");
        const makanan = document.getElementById("makanan");

        const totalHarga = document.getElementById("totalHarga");

        function hitungHarga() {

            let totalPelayanan = 0;

            if (penginapan.checked) {
                totalPelayanan += 1000000;
            }

            if (transportasi.checked) {
                totalPelayanan += 1200000;
            }

            if (makanan.checked) {
                totalPelayanan += 500000;
            }

            const total =
                totalPelayanan *
                Number(durasi.value) *
                Number(peserta.value);

            totalHarga.textContent = new Intl.NumberFormat("id-ID", {
                style: "currency",
                currency: "IDR",
                maximumFractionDigits: 0
            }).format(total);

        }

        [durasi, peserta, penginapan, transportasi, makanan].forEach(function (input) {
            input.addEventListener("input", hitungHarga);
            input.addEventListener("change", hitungHarga);
        });

        document.getElementById("editForm").addEventListener("submit", function(event) {

            const pelayananDipilih =
                penginapan.checked ||
                transportasi.checked ||
                makanan.checked;

            if (!pelayananDipilih) {
                event.preventDefault();
                alert("Pilih minimal satu pelayanan.");
            }

            if (Number(durasi.value) < 1 || Number(peserta.value) < 1) {
                event.preventDefault();
                alert("Durasi dan jumlah pendaki minimal 1.");
            }

        });

        hitungHarga();

    </script>

</body>
</html>

<?php
mysqli_close($conn);
?>
