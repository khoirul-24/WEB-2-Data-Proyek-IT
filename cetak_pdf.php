<?php
session_start();
include 'koneksi.php';

if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Data Transaksi Keuangan - 251011750228</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            font-family: Arial, sans-serif;
            color: #1f2937;
            background: #ffffff;
        }
        .kop-laporan {
            border-bottom: 3px solid #db2777;
            padding-bottom: 10px;
            margin-bottom: 20px;
        }
        .table th {
            background-color: #065f46 !important;
            color: #ffffff !important;
            -webkit-print-color-adjust: exact;
        }
        @media print {
            .no-print {
                display: none;
            }
        }
    </style>
</head>
<body onload="window.print()">

<div class="container mt-4">
    <div class="no-print mb-3 text-end">
        <button onclick="window.print()" class="btn btn-sm text-white" style="background-color:#10b981;">Simpan sebagai PDF / Cetak</button>
        <a href="index.php" class="btn btn-sm text-white" style="background-color:#db2777;">Kembali</a>
    </div>

    <div class="kop-laporan text-center">
        <h4 class="fw-bold mb-1" style="color:#be185d;">LAPORAN DATA TRANSAKSI KEUANGAN</h4>
        <p class="mb-0 small">Program Studi Sistem Informasi S-1 | Universitas Pamulang</p>
        <p class="mb-0 small">NIM Mahasiswa: <strong>251011750228</strong> | Tanggal Cetak: <?= date('d-m-Y'); ?></p>
    </div>

    <table class="table table-bordered table-sm align-middle">
        <thead>
            <tr>
                <th>No</th>
                <th>Kode</th>
                <th>Tanggal</th>
                <th>Keterangan</th>
                <th>Jenis</th>
                <th>Nominal</th>
                <th>Metode</th>
                <th>Bukti</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $no = 1;
            $total_masuk = 0;
            $total_keluar = 0;
            $query = mysqli_query($koneksi, "SELECT * FROM transaksi_keuangan ORDER BY tanggal ASC");
            while ($row = mysqli_fetch_assoc($query)) :
                if ($row['jenis_transaksi'] == 'Pemasukan') {
                    $total_masuk += $row['nominal'];
                } else {
                    $total_keluar += $row['nominal'];
                }
            ?>
            <tr>
                <td><?= $no++; ?></td>
                <td><?= $row['kode_transaksi']; ?></td>
                <td><?= $row['tanggal']; ?></td>
                <td><?= $row['keterangan']; ?></td>
                <td><?= $row['jenis_transaksi']; ?></td>
                <td>Rp <?= number_format($row['nominal'], 0, ',', '.'); ?></td>
                <td><?= $row['metode_pembayaran']; ?></td>
                <td class="text-center">
                    <img src="uploads/<?= $row['bukti_foto']; ?>" width="45" height="35" style="object-fit:cover;">
                </td>
            </tr>
            <?php endwhile; ?>
        </tbody>
        <tfoot>
            <tr>
                <th colspan="5" class="text-end bg-light text-dark">Total Pemasukan</th>
                <th colspan="3" class="bg-light" style="color:#059669;">Rp <?= number_format($total_masuk, 0, ',', '.'); ?></th>
            </tr>
            <tr>
                <th colspan="5" class="text-end bg-light text-dark">Total Pengeluaran</th>
                <th colspan="3" class="bg-light" style="color:#db2777;">Rp <?= number_format($total_keluar, 0, ',', '.'); ?></th>
            </tr>
            <tr>
                <th colspan="5" class="text-end bg-light text-dark">Saldo Akhir</th>
                <th colspan="3" class="bg-light text-dark">Rp <?= number_format($total_masuk - $total_keluar, 0, ',', '.'); ?></th>
            </tr>
        </tfoot>
    </table>
</div>

</body>
</html>