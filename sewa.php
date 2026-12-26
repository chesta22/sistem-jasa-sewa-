<?php
require 'koneksi.php';

$cari = isset($_GET['cari']) ? mysqli_real_escape_string($conn, trim($_GET['cari'])) : '';

$qLayanan = mysqli_query($conn, "SELECT * FROM layanan_sewa ORDER BY nama_layanan ASC");
$daftarLayanan = [];
while ($row = mysqli_fetch_assoc($qLayanan)) {
    $daftarLayanan[] = $row;
}

$sqlTransaksi = "SELECT t.*, l.kode, l.nama_layanan, l.satuan, l.tarif
                 FROM transaksi_sewa t
                 JOIN layanan_sewa l ON t.layanan_id = l.id";

if ($cari !== '') {
    $sqlTransaksi .= " WHERE t.no_struk LIKE '%$cari%' OR t.nama_penyewa LIKE '%$cari%' OR l.nama_layanan LIKE '%$cari%'";
}

$sqlTransaksi .= " ORDER BY t.id DESC";
$qTransaksi = mysqli_query($conn, $sqlTransaksi);

$daftarTransaksi = [];
$totalOmzet      = 0;
$aktifSewa       = 0;

while ($row = mysqli_fetch_assoc($qTransaksi)) {
    $daftarTransaksi[] = $row;
    $totalOmzet += (int) $row['total_bayar'];
    if ($row['status_sewa'] === 'Aktif') {
        $aktifSewa++;
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kasir Jasa Sewa</title>
    <link id="main-css" rel="stylesheet" href="style.css">
</head>
<body>
    <div class="wrapper">
        <header class="topbar">
            <div>
                <h1>Kasir Transaksi Jasa Sewa</h1>
                <p>Input sewa, hitung otomatis, dan cetak struk transaksi</p>
            </div>
            <button id="toggle-css-btn" class="btn-toggle" type="button" onclick="toggleCSS()">
                Matikan CSS
            </button>
        </header>

        <section class="stats-grid">
            <div class="stat-card">
                <span>Total Transaksi</span>
                <strong><?= count($daftarTransaksi) ?></strong>
            </div>
            <div class="stat-card">
                <span>Sewa Aktif</span>
                <strong><?= $aktifSewa ?></strong>
            </div>
            <div class="stat-card">
                <span>Total Pendapatan</span>
                <strong>Rp <?= number_format($totalOmzet, 0, ',', '.') ?></strong>
            </div>
        </section>

        <main class="pos-grid">
            <section class="card">
                <h2>Form Kasir Sewa</h2>
                <form action="proses.php" method="POST" class="form-grid">
                    <div class="field">
                        <label for="nama_penyewa">Nama Penyewa</label>
                        <input type="text" id="nama_penyewa" name="nama_penyewa" required>
                    </div>
                    <div class="field">
                        <label for="no_hp">No. HP / WhatsApp</label>
                        <input type="text" id="no_hp" name="no_hp" required>
                    </div>
                    <div class="field full">
                        <label for="layanan_id">Item / Jasa Sewa</label>
                        <select id="layanan_id" name="layanan_id" required onchange="hitungKasir()">
                            <option value="" data-tarif="0" data-satuan="Hari">-- Pilih Layanan Sewa --</option>
                            <?php foreach ($daftarLayanan as $l): ?>
                                <option value="<?= $l['id'] ?>" data-tarif="<?= $l['tarif'] ?>" data-satuan="<?= htmlspecialchars($l['satuan']) ?>">
                                    <?= htmlspecialchars($l['kode']) ?> - <?= htmlspecialchars($l['nama_layanan']) ?> (Rp <?= number_format($l['tarif'], 0, ',', '.') ?>/<?= htmlspecialchars($l['satuan']) ?>)
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="field">
                        <label for="tanggal_mulai">Tanggal Mulai</label>
                        <input type="date" id="tanggal_mulai" name="tanggal_mulai" value="<?= date('Y-m-d') ?>" required>
                    </div>
                    <div class="field">
                        <label for="durasi">Durasi (<span id="label-satuan">Hari</span>)</label>
                        <input type="number" id="durasi" name="durasi" min="1" value="1" required oninput="hitungKasir()">
                    </div>
                    <div class="field">
                        <label for="diskon">Diskon (Rp)</label>
                        <input type="number" id="diskon" name="diskon" min="0" value="0" oninput="hitungKasir()">
                    </div>
                    <div class="field">
                        <label for="uang_dibayar">Uang Dibayar (Rp)</label>
                        <input type="number" id="uang_dibayar" name="uang_dibayar" min="0" value="0" required oninput="hitungKasir()">
                    </div>

                    <div class="summary-box full">
                        <div class="summary-row">
                            <span>Tarif Satuan</span>
                            <strong id="tampil-tarif">Rp 0</strong>
                        </div>
                        <div class="summary-row">
                            <span>Subtotal</span>
                            <strong id="tampil-subtotal">Rp 0</strong>
                        </div>
                        <div class="summary-row total">
                            <span>Total Bayar</span>
                            <strong id="tampil-total">Rp 0</strong>
                        </div>
                        <div class="summary-row">
                            <span>Kembalian</span>
                            <strong id="tampil-kembalian">Rp 0</strong>
                        </div>
                    </div>

                    <button type="submit" name="simpan_transaksi" class="btn-primary full">
                        Proses & Cetak Struk
                    </button>
                </form>
            </section>

            <section class="card">
                <h2>Tambah Daftar Jasa Sewa</h2>
                <form action="proses.php" method="POST" class="form-grid">
                    <div class="field">
                        <label for="kode">Kode</label>
                        <input type="text" id="kode" name="kode" placeholder="SW-05" required>
                    </div>
                    <div class="field">
                        <label for="satuan">Satuan</label>
                        <select id="satuan" name="satuan">
                            <option value="Hari">Hari</option>
                            <option value="Jam">Jam</option>
                            <option value="Paket">Paket</option>
                        </select>
                    </div>
                    <div class="field full">
                        <label for="nama_layanan">Nama Jasa / Barang</label>
                        <input type="text" id="nama_layanan" name="nama_layanan" required>
                    </div>
                    <div class="field full">
                        <label for="tarif">Tarif (Rp)</label>
                        <input type="number" id="tarif" name="tarif" min="0" required>
                    </div>
                    <button type="submit" name="tambah_layanan" class="btn-secondary full">
                        + Simpan Layanan
                    </button>
                </form>
            </section>
        </main>

        <section class="card table-card">
            <div class="table-top">
                <h2>Riwayat Transaksi Sewa</h2>
                <form action="sewa.php" method="GET" class="search-form">
                    <input type="text" name="cari" value="<?= htmlspecialchars($cari) ?>" placeholder="Cari no struk / penyewa...">
                    <button type="submit" class="btn-secondary">Cari</button>
                </form>
            </div>

            <div class="table-responsive">
                <table>
                    <thead>
                        <tr>
                            <th>No. Struk</th>
                            <th>Penyewa</th>
                            <th>Layanan</th>
                            <th>Mulai</th>
                            <th>Durasi</th>
                            <th>Total</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($daftarTransaksi as $t): ?>
                            <tr>
                                <td><strong><?= htmlspecialchars($t['no_struk']) ?></strong></td>
                                <td>
                                    <?= htmlspecialchars($t['nama_penyewa']) ?><br>
                                    <small><?= htmlspecialchars($t['no_hp']) ?></small>
                                </td>
                                <td><?= htmlspecialchars($t['nama_layanan']) ?></td>
                                <td><?= htmlspecialchars($t['tanggal_mulai']) ?></td>
                                <td><?= $t['durasi'] ?> <?= htmlspecialchars($t['satuan']) ?></td>
                                <td>Rp <?= number_format($t['total_bayar'], 0, ',', '.') ?></td>
                                <td>
                                    <span class="badge <?= $t['status_sewa'] === 'Selesai' ? 'badge-done' : 'badge-active' ?>">
                                        <?= htmlspecialchars($t['status_sewa']) ?>
                                    </span>
                                </td>
                                <td class="actions">
                                    <a class="btn-sm btn-print" href="struk.php?id=<?= $t['id'] ?>" target="_blank">Struk</a>
                                    <?php if ($t['status_sewa'] === 'Aktif'): ?>
                                        <a class="btn-sm btn-done" href="proses.php?aksi=selesai&id=<?= $t['id'] ?>">Selesai</a>
                                    <?php endif; ?>
                                    <a class="btn-sm btn-del" href="proses.php?aksi=hapus&id=<?= $t['id'] ?>" onclick="return confirm('Hapus transaksi ini?')">Hapus</a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </section>
    </div>

    <script src="script.js"></script>
</body>
</html>
