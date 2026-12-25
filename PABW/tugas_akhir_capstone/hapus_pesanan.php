
<?php

require_once "config/database.php";

// Proses penghapusan ketika form dikirim
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $id = filter_input(INPUT_POST, "id", FILTER_VALIDATE_INT);

    if (!$id || $id <= 0) {
        header("Location: pesanan.php");
        exit;
    }

    $query = mysqli_prepare(
        $conn,
        "DELETE FROM pemesanan WHERE id = ?"
    );

    mysqli_stmt_bind_param($query, "i", $id);

    if (mysqli_stmt_execute($query)) {
        mysqli_stmt_close($query);
        mysqli_close($conn);

        header("Location: pesanan.php?status=dihapus");
        exit;
    }

    mysqli_stmt_close($query);

    $pesanError = "Data gagal dihapus.";
}

// Mengambil ID dari URL untuk menampilkan konfirmasi
$id = filter_input(INPUT_GET, "id", FILTER_VALIDATE_INT);

if (!$id || $id <= 0) {
    mysqli_close($conn);
    die("ID pemesanan tidak valid.");
}

$query = mysqli_prepare(
    $conn,
    "SELECT * FROM pemesanan WHERE id = ?"
);

mysqli_stmt_bind_param($query, "i", $id);
mysqli_stmt_execute($query);

$result = mysqli_stmt_get_result($query);
$data = mysqli_fetch_assoc($result);

mysqli_stmt_close($query);

if (!$data) {
    mysqli_close($conn);
    die("Data pemesanan tidak ditemukan.");
}

?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Hapus Pemesanan - Ciremai Explore</title>

    <link rel="stylesheet" href="assets/css/style.css">

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f7f2;
            margin: 0;
            padding: 30px;
        }

        .confirmation {
            max-width: 500px;
            margin: 70px auto;
            padding: 30px;
            background: white;
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.08);
            text-align: center;
        }

        .confirmation h2 {
            color: #244b32;
            margin-bottom: 15px;
        }

        .confirmation p {
            color: #555;
            line-height: 1.6;
        }

        .booking-info {
            background: #f4f7f2;
            padding: 15px;
            border-radius: 8px;
            margin: 20px 0;
            text-align: left;
        }

        .button-group {
            display: flex;
            justify-content: center;
            gap: 10px;
            margin-top: 25px;
        }

        .btn {
            display: inline-block;
            padding: 11px 20px;
            border: none;
            border-radius: 6px;
            text-decoration: none;
            cursor: pointer;
            font-size: 14px;
        }

        .btn-delete {
            background: #c0392b;
            color: white;
        }

        .btn-cancel {
            background: #e5e5e5;
            color: #333;
        }

        .error {
            color: #c0392b;
            margin-top: 15px;
        }
    </style>
</head>

<body>

    <div class="confirmation">

        <h2>Konfirmasi Penghapusan</h2>

        <p>
            Apakah kamu yakin ingin menghapus data pemesanan ini?
        </p>

        <div class="booking-info">

            <p>
                <strong>Nama:</strong>
                <?= htmlspecialchars($data["nama"]); ?>
            </p>

            <p>
                <strong>Paket:</strong>
                <?= htmlspecialchars($data["paket"]); ?>
            </p>

            <p>
                <strong>Tanggal:</strong>
                <?= htmlspecialchars($data["tanggal"]); ?>
            </p>

        </div>

        <?php if (isset($pesanError)): ?>
            <p class="error">
                <?= htmlspecialchars($pesanError); ?>
            </p>
        <?php endif; ?>

        <div class="button-group">

            <a href="pesanan.php" class="btn btn-cancel">
                Batal
            </a>

            <form action="hapus_pesanan.php" method="POST">

                <input
                    type="hidden"
                    name="id"
                    value="<?= (int) $data["id"]; ?>"
                >

                <button type="submit" class="btn btn-delete">
                    Ya, Hapus
                </button>

            </form>

        </div>

    </div>

</body>
</html>

<?php
mysqli_close($conn);
?>
