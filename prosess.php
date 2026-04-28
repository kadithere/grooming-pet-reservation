<?php

// connect to database mysl

$db_host = "localhost";
$db_user = "root";
$db_pass ="";
$db_name = "groom_rev";

$conn = mysqli_connect($db_host, $db_user, $db_pass, $db_name);

// if (!$conn){
//     echo "error";
// } else {
//     echo "aman";
// }


$nama_mhs1 = trim($_POST['nama_mhs1'] ?? '');
$nim_mhs1 = trim($_POST['nim_mhs1'] ?? '');
$nama_mhs2 = trim($_POST['nama_mhs2'] ?? '');
$nim_mhs2 = trim($_POST['nim_mhs2'] ?? '');


// ambil data dari form data hewan peliharaan
$nama_pemilik = trim($_POST['nama_pemilik'] ?? '');
$no_hp = trim($_POST['no_hp'] ?? '');
$nama_hewan = trim($_POST['nama_hewan'] ?? '');
$jenis_hewan = trim($_POST['jenis_hewan'] ?? '');
$berat_hewan = floatval($_POST['berat_hewan'] ?? '');
$ukuran_hewan = trim($_POST['ukuran_hewan'] ?? '');


// ambil data paket dan layanan dari form
$paket_raw = trim($_POST['paket'] ?? '');
$layanan_tambahan = intval($_POST['layanan'] ?? '');
$jenis_tambahan = trim($_POST['jenis_tambahan'] ?? '');
$jadwal = trim($_POST['jadwal'] ?? '');
$metode_pembayaran = trim($_POST['metode_pembayaran'] ?? '');
$catatan = trim($_POST['catatan'] ?? '');

// jika kosong throw error
if (empty($nama_mhs1) || empty($nim_mhs1) || empty($nama_mhs2) || empty($nim_mhs2) || empty($nama_pemilik) || empty($paket_raw) || empty($jadwal) || empty($metode_bayar)) {
    die ('Error: mohon lengkapi semua field yang diperlukan.');
}

// logic diskon menggunakan digit akhir nim mahasiswa
$digit_akhir_nim1 = substr($nim_mhs1, -1);
$digit_akhir_nim2 = substr($nim_mhs2, -1);

$hasil_jumlah = $digit_akhir_nim1 + $digit_akhir_nim2;

// pengecekan genap atau ganjil



?>