
<?php

require_once "config/database.php";

// ========================================
// 1. MEMERIKSA METODE PENGIRIMAN
// ========================================

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: pesanan.php");
    exit;
}

// ========================================
// 2. MENGAMBIL DATA FORMULIR
// ========================================

$id = (int) ($_POST["id"] ?? 0);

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
// 3. VALIDASI ID DAN DATA
// ========================================

if (
    $id <= 0 ||
    $nama === "" ||
    $whatsapp === "" ||
    $durasi < 1 ||
    $jumlah_peserta < 1 ||
    $tanggal === ""
) {
    die("Data pemesanan tidak lengkap atau tidak valid.");
}

// ========================================
// 4. MEMERIKSA DATA PEMESANAN
// ========================================

$cekQuery = "SELECT id FROM pemesanan WHERE id = ?";
$cekStmt = mysqli_prepare($conn, $cekQuery);

mysqli_stmt_bind_param($cekStmt, "i", $id);
mysqli_stmt_execute($cekStmt);

$cekResult = mysqli_stmt_get_result($cekStmt);
$pesananAda = mysqli_fetch_assoc($cekResult);

mysqli_stmt_close($cekStmt);

if (!$pesananAda) {
    die("Data pemesanan tidak ditemukan.");
}

// ========================================
// 5. MEMERIKSA PAKET
// ========================================

$daftarPaket = [
    "Basic Hiking" => 250000,
    "Camping Adventure" => 450000,
    "Group Adventure" => 350000
];

if (!array_key_exists($paket, $daftarPaket)) {
    die("Pilihan paket tidak valid.");
}

$harga_paket = $daftarPaket[$paket];

// ========================================
// 6. MENGHITUNG HARGA PELAYANAN
// ========================================

$harga_penginapan = 1000000;
$harga_transportasi = 1200000;
$harga_makanan = 500000;

$harga_pelayanan =
    ($penginapan * $harga_penginapan) +
    ($transportasi * $harga_transportasi) +
    ($makanan * $harga_makanan);

// Minimal satu pelayanan harus dipilih
if ($harga_pelayanan === 0) {
    die("Silakan pilih minimal satu pelayanan.");
}

// ========================================
// 7. MENGHITUNG TOTAL TAGIHAN
// ========================================

$total_tagihan =
    $harga_pelayanan * $durasi * $jumlah_peserta;

// ========================================
// 8. VALIDASI TANGGAL
// ========================================

$tanggalObj = DateTime::createFromFormat("Y-m-d", $tanggal);

if (
    !$tanggalObj ||
    $tanggalObj->format("Y-m-d") !== $tanggal ||
    $tanggal < date("Y-m-d")
) {
    die("Tanggal pendakian tidak valid.");
}

// ========================================
// 9. VALIDASI JALUR PENDAKIAN
// ========================================

$daftarJalur = [
    "Apuy",
    "Linggarjati",
    "Palutungan"
];

if (!in_array($jalur, $daftarJalur, true)) {
    die("Pilihan jalur pendakian tidak valid.");
}

// ========================================
// 10. MEMPERBARUI DATA DATABASE
// ========================================

$query = "UPDATE pemesanan SET
    nama = ?,
    whatsapp = ?,
    paket = ?,
    durasi = ?,
    jumlah_peserta = ?,
    penginapan = ?,
    transportasi = ?,
    makanan = ?,
    harga_paket = ?,
    total_tagihan = ?,
    tanggal = ?,
    jalur = ?,
    catatan = ?
    WHERE id = ?";

$stmt = mysqli_prepare($conn, $query);

if (!$stmt) {
    die("Gagal menyiapkan perubahan data.");
}

// Menghubungkan data dengan query
mysqli_stmt_bind_param(
    $stmt,
    "sssiiiiiiisssi",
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
    $catatan,
    $id
);

// ========================================
// 11. MENJALANKAN UPDATE
// ========================================

if (mysqli_stmt_execute($stmt)) {

    mysqli_stmt_close($stmt);
    mysqli_close($conn);

    header("Location: pesanan.php?status=diubah");
    exit;

} else {

    echo "Gagal memperbarui pemesanan: " .
         htmlspecialchars(mysqli_stmt_error($stmt));

}

mysqli_stmt_close($stmt);
mysqli_close($conn);

?>
