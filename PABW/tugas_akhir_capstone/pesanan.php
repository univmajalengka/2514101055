
<?php

require_once "config/database.php";

// ========================================
// 1. MENGAMBIL DATA PEMESANAN
// ========================================

$query = "SELECT * FROM pemesanan ORDER BY created_at DESC";
$result = mysqli_query($conn, $query);

if (!$result) {
    die("Gagal mengambil data: " . mysqli_error($conn));
}

// ========================================
// 2. FORMAT HARGA RUPIAH
// ========================================

function rupiah($angka) {
    return "Rp" . number_format($angka, 0, ",", ".");
}

// ========================================
// 3. MENAMPILKAN PELAYANAN
// ========================================

function daftarPelayanan($data) {

    $pelayanan = [];

    if ($data["penginapan"] == 1) {
        $pelayanan[] = "Penginapan";
    }

    if ($data["transportasi"] == 1) {
        $pelayanan[] = "Transportasi";
    }

    if ($data["makanan"] == 1) {
        $pelayanan[] = "Makanan";
    }

    return implode(", ", $pelayanan);
}

?>

<!DOCTYPE html>
<html lang="id">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Daftar Pesanan | Ciremai Explore</title>

    <link rel="stylesheet" href="assets/css/style.css">

    <style>

        .order-section {
            padding: 120px 7% 70px;
            min-height: 100vh;
            background: #f5f7f2;
        }

        .order-container {
            max-width: 1200px;
            margin: auto;
        }

        .order-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 20px;
            margin-bottom: 30px;
            flex-wrap: wrap;
        }

        .order-header h1 {
            color: #1b4332;
            font-size: 30px;
            margin-bottom: 8px;
        }

        .order-header p {
            color: #666;
        }

        .order-button {
            display: inline-block;
            padding: 12px 20px;
            background: #2d6a4f;
            color: white;
            text-decoration: none;
            border-radius: 8px;
        }

        .order-button:hover {
            background: #1b4332;
        }

        .order-alert {
            background: #d8f3dc;
            color: #1b4332;
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 20px;
        }

        .order-table-wrapper {
            background: white;
            border-radius: 12px;
            padding: 20px;
            overflow-x: auto;
            box-shadow: 0 5px 20px rgba(0,0,0,0.05);
        }

        .order-table {
            width: 100%;
            border-collapse: collapse;
            min-width: 1100px;
        }

        .order-table th,
        .order-table td {
            padding: 14px;
            border-bottom: 1px solid #eee;
            text-align: left;
            font-size: 14px;
        }

        .order-table th {
            background: #1b4332;
            color: white;
        }

        .order-table tr:hover {
            background: #f8faf8;
        }

        .action-link {
            display: inline-block;
            padding: 7px 11px;
            border-radius: 5px;
            text-decoration: none;
            color: white;
            font-size: 12px;
            margin: 2px;
        }

        .edit-link {
            background: #e09f3e;
        }

        .delete-link {
            background: #c1121f;
        }

        .empty-order {
            text-align: center;
            padding: 40px;
            color: #777;
        }

        @media (max-width: 768px) {

            .order-section {
                padding: 100px 4% 50px;
            }

            .order-header h1 {
                font-size: 24px;
            }

        }

    </style>

</head>

<body>

    <!-- NAVIGASI -->

    <nav class="navbar">

        <a href="index.php" class="logo">
            CIREMAI<span>EXPLORE</span>
        </a>

        <div class="nav-links">

            <a href="index.php">Beranda</a>
            <a href="index.php#paket">Paket</a>
            <a href="index.php#tentang">Tentang</a>
            <a href="index.php#pemesanan">Pemesanan</a>

        </div>

    </nav>


    <!-- DAFTAR PEMESANAN -->

    <section class="order-section">

        <div class="order-container">

            <div class="order-header">

                <div>

                    <h1>Daftar Pemesanan</h1>

                    <p>
                        Kelola data pemesanan pendakian Gunung Ciremai.
                    </p>

                </div>

                <a href="index.php#pemesanan" class="order-button">
                    + Buat Pemesanan
                </a>

            </div>


            <!-- NOTIFIKASI -->

            <?php if (isset($_GET["status"])): ?>

                <?php if ($_GET["status"] === "berhasil"): ?>

                    <div class="order-alert">
                        Pemesanan berhasil disimpan!
                    </div>

                <?php elseif ($_GET["status"] === "diubah"): ?>

                    <div class="order-alert">
                        Data pemesanan berhasil diperbarui!
                    </div>

                <?php elseif ($_GET["status"] === "dihapus"): ?>

                    <div class="order-alert">
                        Data pemesanan berhasil dihapus!
                    </div>

                <?php endif; ?>

            <?php endif; ?>


            <!-- TABEL PEMESANAN -->

            <div class="order-table-wrapper">

                <?php if (mysqli_num_rows($result) > 0): ?>

                    <table class="order-table">

                        <thead>

                            <tr>

                                <th>No.</th>
                                <th>Nama</th>
                                <th>WhatsApp</th>
                                <th>Paket</th>
                                <th>Durasi</th>
                                <th>Peserta</th>
                                <th>Pelayanan</th>
                                <th>Tanggal</th>
                                <th>Jalur</th>
                                <th>Total Tagihan</th>
                                <th>Aksi</th>

                            </tr>

                        </thead>

                        <tbody>

                            <?php

                            $no = 1;

                            while ($data = mysqli_fetch_assoc($result)):

                            ?>

                                <tr>

                                    <td>
                                        <?= $no++; ?>
                                    </td>

                                    <td>
                                        <?= htmlspecialchars($data["nama"]); ?>
                                    </td>

                                    <td>
                                        <?= htmlspecialchars($data["whatsapp"]); ?>
                                    </td>

                                    <td>
                                        <?= htmlspecialchars($data["paket"]); ?>
                                    </td>

                                    <td>
                                        <?= (int) $data["durasi"]; ?> hari
                                    </td>

                                    <td>
                                        <?= (int) $data["jumlah_peserta"]; ?> orang
                                    </td>

                                    <td>
                                        <?= htmlspecialchars(daftarPelayanan($data)); ?>
                                    </td>

                                    <td>
                                        <?= date("d-m-Y", strtotime($data["tanggal"])); ?>
                                    </td>

                                    <td>
                                        <?= htmlspecialchars($data["jalur"]); ?>
                                    </td>

                                    <td>
                                        <strong>
                                            <?= rupiah($data["total_tagihan"]); ?>
                                        </strong>
                                    </td>

                                    <td>

                                        <a
                                            href="edit_pesanan.php?id=<?= (int) $data["id"]; ?>"
                                            class="action-link edit-link">
                                            Edit
                                        </a>

                                        <a
                                            href="hapus_pesanan.php?id=<?= (int) $data["id"]; ?>"
                                            class="action-link delete-link">
                                            Hapus
                                        </a>

                                    </td>

                                </tr>

                            <?php endwhile; ?>

                        </tbody>

                    </table>

                <?php else: ?>

                    <div class="empty-order">

                        <h3>Belum Ada Pemesanan</h3>

                        <p>
                            Data pemesanan akan muncul di halaman ini
                            setelah pengunjung mengisi formulir.
                        </p>

                    </div>

                <?php endif; ?>

            </div>

        </div>

    </section>

</body>

</html>

<?php

mysqli_close($conn);

?>
