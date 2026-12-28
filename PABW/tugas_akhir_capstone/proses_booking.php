<?php
require_once "config/database.php";
if ($_SERVER["REQUEST_METHOD"] !== "POST") { header("Location: index.php"); exit; }
$nama=trim($_POST["nama"]??""); $whatsapp=trim($_POST["whatsapp"]??""); $paket=trim($_POST["paket"]??"");
$durasi=filter_input(INPUT_POST,"durasi",FILTER_VALIDATE_INT); $jumlah_peserta=filter_input(INPUT_POST,"jumlah_peserta",FILTER_VALIDATE_INT);
$tanggal=trim($_POST["tanggal"]??""); $jalur=trim($_POST["jalur"]??""); $catatan=trim($_POST["catatan"]??"");
$paketList=["Basic Hiking"=>[250000,1],"Camping Adventure"=>[450000,2],"Group Adventure"=>[350000,null]];
$jalurList=["Apuy","Linggarjati","Palutungan"];
if($nama===""||$whatsapp===""||!isset($paketList[$paket])||$durasi===false||$durasi<1||$jumlah_peserta===false||$jumlah_peserta<1||$tanggal===""||!in_array($jalur,$jalurList,true)){die("Data pemesanan belum lengkap atau tidak valid.");}
if($paket==="Group Adventure"&&$jumlah_peserta<5){die("Paket Group Adventure minimal untuk 5 orang.");}
$durasiPaket=$paketList[$paket][1]; if($durasiPaket!==null&&$durasi!==$durasiPaket){die("Durasi perjalanan tidak sesuai dengan paket yang dipilih.");}
$tanggalObj=DateTime::createFromFormat("Y-m-d",$tanggal);
if(!$tanggalObj||$tanggalObj->format("Y-m-d")!==$tanggal||$tanggal<date("Y-m-d")){die("Tanggal pendakian tidak valid.");}
$harga_paket=$paketList[$paket][0]; $total_tagihan=$harga_paket*$jumlah_peserta;
// Kolom lama dipertahankan agar cocok dengan tabel database yang sudah ada.
$penginapan=0; $transportasi=0; $makanan=0;
$sql="INSERT INTO pemesanan (nama,whatsapp,paket,durasi,jumlah_peserta,penginapan,transportasi,makanan,harga_paket,total_tagihan,tanggal,jalur,catatan) VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?)";
$stmt=mysqli_prepare($conn,$sql); if(!$stmt){die("Gagal menyiapkan penyimpanan: ".htmlspecialchars(mysqli_error($conn)));}
mysqli_stmt_bind_param($stmt,"sssiiiiiiisss",$nama,$whatsapp,$paket,$durasi,$jumlah_peserta,$penginapan,$transportasi,$makanan,$harga_paket,$total_tagihan,$tanggal,$jalur,$catatan);
if(mysqli_stmt_execute($stmt)){mysqli_stmt_close($stmt);mysqli_close($conn);header("Location: pesanan.php?status=berhasil");exit;}
$err=mysqli_stmt_error($stmt);mysqli_stmt_close($stmt);mysqli_close($conn);die("Pemesanan gagal disimpan: ".htmlspecialchars($err));
?>
