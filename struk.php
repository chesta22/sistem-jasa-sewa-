<?php
require 'koneksi.php';

$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;

$sql = "SELECT t.*, l.kode, l.nama_layanan, l.satuan, l.tarif
        FROM transaksi_sewa t
        JOIN layanan_sewa l ON t.layanan_id = l.id
        WHERE t.id = $id LIMIT 1";

$query = mysqli_query($conn, $sql);
$data  = mysqli_fetch_assoc($query);

if (!$data) {
    die("Struk tidak ditemukan.");
}

$tanggalSelesai = date('Y-m-d', strtotime($data['tanggal_mulai'] . " + " . ($data['durasi'] - 1) . " days"));
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Struk <?= htmlspecialchars($data['no_struk']) ?></title>
    <link id="main-css" rel="stylesheet" href="style.css">
</head>
<body class="receipt-page">
    <div class="receipt-toolbar no-print">
        <a href="sewa.php" class="btn-secondary">Kembali ke Kasir</a>
        <button id="toggle-css-btn" type="button" class="btn-toggle" onclick="toggleCSS()">Matikan CSS</button>
        <button type="button" class="btn-primary" onclick="window.print()">Cetak Struk</button>
    </div>

    <div class="receipt-box">
        <div class="receipt-header">
            <h2>RENTAL & SEWA POS</h2>
            <p>Jl. Contoh Raya No. 12, Bekasi</p>
            <p>No. Struk: <strong><?= htmlspecialchars($data['no_struk']) ?></strong></p>
            <p>Tanggal: <?= htmlspecialchars($data['created_at']) ?></p>
        </div>

        <hr>

        <div class="receipt-meta">
            <div><span>Penyewa</span><strong><?= htmlspecialchars($data['nama_penyewa']) ?></strong></div>
            <div><span>No. HP</span><strong><?= htmlspecialchars($data['no_hp']) ?></strong></div>
            <div><span>Mulai Sewa</span><strong><?= htmlspecialchars($data['tanggal_mulai']) ?></strong></div>
            <div><span>Estimasi Selesai</span><strong><?= $tanggalSelesai ?></strong></div>
            <div><span>Status</span><strong><?= htmlspecialchars($data['status_sewa']) ?></strong></div>
        </div>

        <hr>

        <div class="receipt-item">
            <div class="item-title"><?= htmlspecialchars($data['kode']) ?> - <?= htmlspecialchars($data['nama_layanan']) ?></div>
            <div class="item-sub">
                <?= $data['durasi'] ?> <?= htmlspecialchars($data['satuan']) ?> x Rp <?= number_format($data['tarif'], 0, ',', '.') ?>
            </div>
        </div>

        <hr>

        <div class="receipt-totals">
            <div><span>Subtotal</span><span>Rp <?= number_format($data['subtotal'], 0, ',', '.') ?></span></div>
            <div><span>Diskon</span><span>Rp <?= number_format($data['diskon'], 0, ',', '.') ?></span></div>
            <div class="grand"><span>Total Bayar</span><span>Rp <?= number_format($data['total_bayar'], 0, ',', '.') ?></span></div>
            <div><span>Uang Dibayar</span><span>Rp <?= number_format($data['uang_dibayar'], 0, ',', '.') ?></span></div>
            <div><span>Kembalian</span><span>Rp <?= number_format($data['kembalian'], 0, ',', '.') ?></span></div>
        </div>

        <hr>

        <div class="receipt-footer">
            <p>Simpan struk ini sebagai bukti transaksi & pengembalian unit.</p>
            <p>Terima kasih telah menyewa.</p>
        </div>
    </div>

    <script src="script.js"></script>
</body>
</html>
