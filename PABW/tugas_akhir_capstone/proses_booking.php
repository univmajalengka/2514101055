
<?php

require_once "config/database.php";

// ========================================
// 1. MEMERIKSA METODE PENGIRIMAN
// ========================================

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: index.php");
    exit;
}

// ========================================
// 2. MENGAMBIL DATA FORMULIR
// ========================================

$nama = trim($_POST["nama"] ?? "");
$whatsapp = trim($_POST["whatsapp"] ?? "");
$paket = trim($_POST["paket"] ?? "");

$durasi = (int) ($_POST["durasi"] ?? 0);
$jumlah_peserta = (int) ($_POST["jumlah_peserta"] ?? 0);

$tanggal = $_POST["tanggal"] ?? "";
$jalur = trim($_POST["jalur"] ?? "");
$catatan = trim($_POST["catatan"] ?? "");

// Pilihan pelayanan
$penginapan = isset($_POST["penginapan"]) ? 1 : 0;
$transportasi = isset($_POST["transportasi"]) ? 1 : 0;
$makanan = isset($_POST["makanan"]) ? 1 : 0;

// ========================================
// 3. MENENTUKAN HARGA PAKET
// ========================================

$daftar_paket = [
    "Basic Hiking" => 250000,
    "Camping Adventure" => 450000,
    "Group Adventure" => 350000
];

if (!array_key_exists($paket, $daftar_paket)) {
    die("Pilihan paket tidak valid.");
}

$harga_paket = $daftar_paket[$paket];

// ========================================
// 4. MENENTUKAN HARGA PELAYANAN
// ========================================

$harga_penginapan = 1000000;
$harga_transportasi = 1200000;
$harga_makanan = 500000;

$harga_pelayanan = 
    ($penginapan * $harga_penginapan) +
    ($transportasi * $harga_transportasi) +
    ($makanan * $harga_makanan);

// ========================================
// 5. MENGHITUNG TOTAL TAGIHAN
// ========================================

// Perhitungan mengikuti sistem pelayanan:
// Harga pelayanan x durasi x jumlah peserta

$total_tagihan = $harga_pelayanan * $durasi * $jumlah_peserta;

// ========================================
// 6. VALIDASI DATA
// ========================================

if (
    $nama === "" ||
    $whatsapp === "" ||
    $paket === "" ||
    $durasi < 1 ||
    $jumlah_peserta < 1 ||
    $tanggal === "" ||
    $harga_pelayanan === 0
) {
    die("Data pemesanan belum lengkap. Silakan kembali ke formulir.");
}

// Validasi format tanggal
$tanggalObj = DateTime::createFromFormat("Y-m-d", $tanggal);

if (
    !$tanggalObj ||
    $tanggalObj->format("Y-m-d") !== $tanggal ||
    $tanggal < date("Y-m-d")
) {
    die("Tanggal pendakian tidak valid.");
}

// ========================================
// 7. MENYIMPAN DATA KE DATABASE
// ========================================

$query = "INSERT INTO pemesanan (
    nama,
    whatsapp,
    paket,
    durasi,
    jumlah_peserta,
    penginapan,
    transportasi,
    makanan,
    harga_paket,
    total_tagihan,
    tanggal,
    jalur,
    catatan
) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";

$stmt = mysqli_prepare($conn, $query);

if (!$stmt) {
    die("Gagal menyiapkan penyimpanan data: " . mysqli_error($conn));
}

// Menghubungkan data dengan query
mysqli_stmt_bind_param(
    $stmt,
    "sssiiiiiiisss",
    $nama,
    $whatsapp,
    $paket,
    $durasi,
    $jumlah_peserta,
    $penginapan,
    $transportasi,
    $makanan,
    $harga_paket,
    $total_tagihan,
    $tanggal,
    $jalur,
    $catatan
);

// ========================================
// 8. MENJALANKAN PENYIMPANAN
// ========================================

if (mysqli_stmt_execute($stmt)) {

    mysqli_stmt_close($stmt);
    mysqli_close($conn);

    header("Location: pesanan.php?status=berhasil");
    exit;

} else {

    echo "Pemesanan gagal disimpan: " .
         htmlspecialchars(mysqli_stmt_error($stmt));

}

mysqli_stmt_close($stmt);
mysqli_close($conn);

?>
