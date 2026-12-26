<?php
require 'koneksi.php';

if (isset($_POST['simpan_transaksi'])) {
    $nama_penyewa  = mysqli_real_escape_string($conn, trim($_POST['nama_penyewa']));
    $no_hp         = mysqli_real_escape_string($conn, trim($_POST['no_hp']));
    $layanan_id    = (int) $_POST['layanan_id'];
    $tanggal_mulai = mysqli_real_escape_string($conn, $_POST['tanggal_mulai']);
    $durasi        = max(1, (int) $_POST['durasi']);
    $diskon        = max(0, (int) $_POST['diskon']);
    $uang_dibayar  = max(0, (int) $_POST['uang_dibayar']);

    $qLayanan = mysqli_query($conn, "SELECT tarif FROM layanan_sewa WHERE id = $layanan_id LIMIT 1");
    $layanan  = mysqli_fetch_assoc($qLayanan);

    if (!$layanan) {
        header("Location: sewa.php");
        exit;
    }

    $tarif       = (int) $layanan['tarif'];
    $subtotal    = $tarif * $durasi;
    $total_bayar = max(0, $subtotal - $diskon);
    $kembalian   = max(0, $uang_dibayar - $total_bayar);
    $no_struk    = "SW-" . date("YmdHis") . "-" . rand(10, 99);

    $sql = "INSERT INTO transaksi_sewa (
        no_struk, nama_penyewa, no_hp, layanan_id, tanggal_mulai,
        durasi, subtotal, diskon, total_bayar, uang_dibayar, kembalian, status_sewa
    ) VALUES (
        '$no_struk', '$nama_penyewa', '$no_hp', $layanan_id, '$tanggal_mulai',
        $durasi, $subtotal, $diskon, $total_bayar, $uang_dibayar, $kembalian, 'Aktif'
    )";

    if (mysqli_query($conn, $sql)) {
        $lastId = mysqli_insert_id($conn);
        header("Location: struk.php?id=" . $lastId);
        exit;
    }

    header("Location: sewa.php");
    exit;
}

if (isset($_POST['tambah_layanan'])) {
    $kode         = mysqli_real_escape_string($conn, strtoupper(trim($_POST['kode'])));
    $nama_layanan = mysqli_real_escape_string($conn, trim($_POST['nama_layanan']));
    $satuan       = mysqli_real_escape_string($conn, trim($_POST['satuan']));
    $tarif        = max(0, (int) $_POST['tarif']);

    mysqli_query($conn, "INSERT INTO layanan_sewa (kode, nama_layanan, satuan, tarif) VALUES ('$kode', '$nama_layanan', '$satuan', $tarif)");
    header("Location: sewa.php");
    exit;
}

if (isset($_GET['aksi']) && isset($_GET['id'])) {
    $id   = (int) $_GET['id'];
    $aksi = $_GET['aksi'];

    if ($aksi === 'selesai') {
        mysqli_query($conn, "UPDATE transaksi_sewa SET status_sewa = 'Selesai' WHERE id = $id");
    } elseif ($aksi === 'hapus') {
        mysqli_query($conn, "DELETE FROM transaksi_sewa WHERE id = $id");
    }

    header("Location: sewa.php");
    exit;
}
?>
