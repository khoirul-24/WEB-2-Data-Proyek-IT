<?php
session_start();
include 'koneksi.php';

// Proteksi halaman: wajib login
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit;
}

// 1. PROSES TAMBAH DATA (CREATE)
if (isset($_POST['simpan'])) {
    $kode       = mysqli_real_escape_string($koneksi, $_POST['kode_transaksi']);
    $tanggal    = $_POST['tanggal'];
    $keterangan = mysqli_real_escape_string($koneksi, $_POST['keterangan']);
    $jenis      = $_POST['jenis_transaksi'];
    $nominal    = $_POST['nominal'];
    $metode     = mysqli_real_escape_string($koneksi, $_POST['metode_pembayaran']);

    // Proses Upload Gambar Bukti
    $nama_file  = $_FILES['bukti_foto']['name'];
    $tmp_file   = $_FILES['bukti_foto']['tmp_name'];
    $nama_baru  = time() . "_" . $nama_file;
    move_uploaded_file($tmp_file, "uploads/" . $nama_baru);

    $query = "INSERT INTO transaksi_keuangan (kode_transaksi, tanggal, keterangan, jenis_transaksi, nominal, metode_pembayaran, bukti_foto) 
              VALUES ('$kode', '$tanggal', '$keterangan', '$jenis', '$nominal', '$metode', '$nama_baru')";
    mysqli_query($koneksi, $query);
    header("Location: index.php?pesan=tambah");
    exit;
}

// 2. PROSES UBAH DATA (UPDATE)
if (isset($_POST['update'])) {
    $id         = $_POST['id_transaksi'];
    $kode       = mysqli_real_escape_string($koneksi, $_POST['kode_transaksi']);
    $tanggal    = $_POST['tanggal'];
    $keterangan = mysqli_real_escape_string($koneksi, $_POST['keterangan']);
    $jenis      = $_POST['jenis_transaksi'];
    $nominal    = $_POST['nominal'];
    $metode     = mysqli_real_escape_string($koneksi, $_POST['metode_pembayaran']);

    // Cek apakah user mengupload foto baru
    if ($_FILES['bukti_foto']['name'] != "") {
        $nama_file = $_FILES['bukti_foto']['name'];
        $tmp_file  = $_FILES['bukti_foto']['tmp_name'];
        $nama_baru = time() . "_" . $nama_file;
        move_uploaded_file($tmp_file, "uploads/" . $nama_baru);

        $query = "UPDATE transaksi_keuangan SET 
                  kode_transaksi='$kode', tanggal='$tanggal', keterangan='$keterangan', 
                  jenis_transaksi='$jenis', nominal='$nominal', metode_pembayaran='$metode', bukti_foto='$nama_baru' 
                  WHERE id_transaksi='$id'";
    } else {
        $query = "UPDATE transaksi_keuangan SET 
                  kode_transaksi='$kode', tanggal='$tanggal', keterangan='$keterangan', 
                  jenis_transaksi='$jenis', nominal='$nominal', metode_pembayaran='$metode' 
                  WHERE id_transaksi='$id'";
    }
    mysqli_query($koneksi, $query);
    header("Location: index.php?pesan=ubah");
    exit;
}

// 3. PROSES HAPUS DATA (DELETE)
if (isset($_GET['hapus'])) {
    $id = $_GET['hapus'];
    mysqli_query($koneksi, "DELETE FROM transaksi_keuangan WHERE id_transaksi='$id'");
    header("Location: index.php?pesan=hapus");
    exit;
}

// Hitung Total Pemasukan & Pengeluaran untuk Kartu Ringkasan
$q_masuk  = mysqli_query($koneksi, "SELECT SUM(nominal) AS total FROM transaksi_keuangan WHERE jenis_transaksi='Pemasukan'");
$d_masuk  = mysqli_fetch_assoc($q_masuk);
$total_masuk = $d_masuk['total'] ? $d_masuk['total'] : 0;

$q_keluar = mysqli_query($koneksi, "SELECT SUM(nominal) AS total FROM transaksi_keuangan WHERE jenis_transaksi='Pengeluaran'");
$d_keluar = mysqli_fetch_assoc($q_keluar);
$total_keluar = $d_keluar['total'] ? $d_keluar['total'] : 0;

$saldo = $total_masuk - $total_keluar;
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Transaksi Keuangan - UAS Web 2</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #fdf8fa; /* Latar sangat lembut bernuansa pink-putih */
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            margin: 0;
            color: #1f2937;
        }
        /* Tema Flat: Pink & Hijau */
        .topbar {
            background-color: #db2777; /* Pink Rose Deep Flat */
            color: #ffffff;
            padding: 14px 24px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .sidebar {
            background-color: #064e3b; /* Hijau Forest Gelap Flat (Kontras elegan & nyaman) */
            min-height: calc(100vh - 56px);
            color: #ecfdf5;
            padding-top: 20px;
        }
        .sidebar a {
            display: block;
            color: #d1fae5;
            text-decoration: none;
            padding: 12px 20px;
            border-left: 4px solid transparent;
            font-size: 15px;
        }
        .sidebar a:hover, .sidebar a.active {
            background-color: #065f46;
            color: #ffffff;
            border-left: 4px solid #f472b6; /* Aksen Pink Terang */
        }
        .sidebar a.logout-link:hover {
            background-color: #831843;
            border-left: 4px solid #f43f5e;
            color: #ffffff;
        }
        .card-flat {
            border: 1px solid #f3e8ee;
            border-radius: 6px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.03);
        }
        /* Kartu Statistik Flat Pink & Hijau */
        .stat-hijau {
            background-color: #10b981; /* Hijau Emerald */
            color: #ffffff;
            border: none;
        }
        .stat-pink {
            background-color: #ec4899; /* Pink Vibrant */
            color: #ffffff;
            border: none;
        }
        .stat-duo {
            background-color: #ffffff;
            border-left: 5px solid #10b981;
            border-right: 5px solid #ec4899;
            color: #064e3b;
        }
        /* Tombol Flat */
        .btn-hijau {
            background-color: #10b981;
            border: none;
            color: #ffffff;
            border-radius: 4px;
            font-weight: 500;
        }
        .btn-hijau:hover {
            background-color: #059669;
            color: #ffffff;
        }
        .btn-pink {
            background-color: #ec4899;
            border: none;
            color: #ffffff;
            border-radius: 4px;
            font-weight: 500;
        }
        .btn-pink:hover {
            background-color: #db2777;
            color: #ffffff;
        }
        .btn-pink-outline {
            background-color: #fce7f3;
            border: 1px solid #f9a8d4;
            color: #be185d;
            border-radius: 4px;
            font-weight: 500;
        }
        .btn-pink-outline:hover {
            background-color: #fbcfe8;
            color: #9d174d;
        }
        /* Tabel */
        .table thead th {
            background-color: #065f46; /* Hijau Tua Flat */
            color: #ffffff;
            border-color: #047857;
            font-weight: 600;
        }
        .badge-masuk {
            background-color: #d1fae5;
            color: #065f46;
            border: 1px solid #6ee7b7;
            font-weight: 600;
            padding: 5px 9px;
        }
        .badge-keluar {
            background-color: #fce7f3;
            color: #be185d;
            border: 1px solid #f9a8d4;
            font-weight: 600;
            padding: 5px 9px;
        }
        .img-thumb {
            width: 55px;
            height: 40px;
            object-fit: cover;
            border-radius: 4px;
            border: 2px solid #fbcfe8;
            cursor: pointer;
        }
    </style>
</head>
<body>

<!-- TOPBAR PINK -->
<div class="topbar">
    <div class="fw-bold fs-5">
        AHN FINANCE
    </div>
    <div class="small">Welcome Back, <strong>NDEY</strong> </div>
</div>

<div class="container-fluid">
    <div class="row">
        <!-- SIDEBAR HIJAU -->
        <div class="col-md-2 px-0 sidebar">
            <div class="px-3 mb-3">
                <small class="text-uppercase fw-bold" style="font-size:11px; color:#6ee7b7;">Menu Utama</small>
            </div>
            <a href="index.php" class="active">Data Transaksi Keuangan</a>
            <a href="cetak_pdf.php" target="_blank">Cetak Laporan PDF</a>
            <a href="logout.php" class="logout-link mt-3" onclick="return confirm('Yakin ingin keluar dari sistem?')">Logout</a>
            
            <div class="p-3 mt-4 mx-2" style="background-color:#065f46; border-radius:5px; border-top:3px solid #ec4899;">
                <small class="d-block" style="color:#a7f3d0;">Mahasiswa:</small>
                <strong class="small d-block text-white">Ndey</strong>
                <strong class="small d-block text-white">251011750228</strong>
                <small class="d-block mt-1" style="color:#d1fae5;">Prodi: Sistem Informasi</small>
                <small class="d-block" style="color:#d1fae5;">Matkul: Pemrograman Web 2</small>
            </div>
        </div>

        <!-- KONTEN UTAMA -->
        <div class="col-md-10 p-4">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <div>
                    <h4 class="fw-bold mb-0" style="color:#831843;">Data Transaksi Keuangan</h4>
                    <small class="text-muted">Manajemen pemasukan dan pengeluaran kas operasional</small>
                </div>
                <div>
                    <button class="btn btn-hijau me-1" data-bs-toggle="modal" data-bs-target="#modalTambah">+ Add Data</button>
                    <a href="cetak_pdf.php" target="_blank" class="btn btn-pink">Report Data (PDF)</a>
                </div>
            </div>

            <!-- NOTIFIKASI -->
            <?php if (isset($_GET['pesan'])) : ?>
                <?php if ($_GET['pesan'] == 'tambah') : ?>
                    <div class="alert py-2 border-0" style="background:#10b981; color:white;">Data transaksi berhasil ditambahkan!</div>
                <?php elseif ($_GET['pesan'] == 'ubah') : ?>
                    <div class="alert py-2 border-0" style="background:#059669; color:white;">Data transaksi berhasil diperbarui!</div>
                <?php elseif ($_GET['pesan'] == 'hapus') : ?>
                    <div class="alert py-2 border-0" style="background:#ec4899; color:white;">Data transaksi telah dihapus!</div>
                <?php endif; ?>
            <?php endif; ?>

            <!-- KARTU RINGKASAN (HIJAU & PINK) -->
            <div class="row mb-4">
                <div class="col-md-4 mb-2">
                    <div class="card card-flat stat-hijau p-3">
                        <small class="text-uppercase opacity-75 fw-semibold">Total Pemasukan</small>
                        <h4 class="fw-bold mb-0 mt-1">Rp <?= number_format($total_masuk, 0, ',', '.'); ?></h4>
                    </div>
                </div>
                <div class="col-md-4 mb-2">
                    <div class="card card-flat stat-pink p-3">
                        <small class="text-uppercase opacity-75 fw-semibold">Total Pengeluaran</small>
                        <h4 class="fw-bold mb-0 mt-1">Rp <?= number_format($total_keluar, 0, ',', '.'); ?></h4>
                    </div>
                </div>
                <div class="col-md-4 mb-2">
                    <div class="card card-flat stat-duo p-3">
                        <small class="text-uppercase text-muted fw-semibold">Sisa Saldo Bersih</small>
                        <h4 class="fw-bold mb-0 mt-1" style="color:#db2777;">Rp <?= number_format($saldo, 0, ',', '.'); ?></h4>
                    </div>
                </div>
            </div>

            <!-- TABEL DATA TRANSAKSI -->
            <div class="card card-flat p-3 bg-white">
                <div class="table-responsive">
                    <table class="table table-bordered table-hover align-middle mb-0">
                        <thead>
                            <tr>
                                <th width="4%">No</th>
                                <th>Kode</th>
                                <th>Tanggal</th>
                                <th>Keterangan Transaksi</th>
                                <th>Jenis</th>
                                <th>Nominal</th>
                                <th>Metode</th>
                                <th>Bukti</th>
                                <th width="14%">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $no = 1;
                            $data = mysqli_query($koneksi, "SELECT * FROM transaksi_keuangan ORDER BY id_transaksi ASC");
                            while ($row = mysqli_fetch_assoc($data)) :
                            ?>
                            <tr>
                                <td><?= $no++; ?></td>
                                <td class="fw-bold" style="color:#065f46;"><?= $row['kode_transaksi']; ?></td>
                                <td><?= $row['tanggal']; ?></td>
                                <td><?= $row['keterangan']; ?></td>
                                <td>
                                    <?php if ($row['jenis_transaksi'] == 'Pemasukan') : ?>
                                        <span class="badge badge-masuk rounded-1">Pemasukan</span>
                                    <?php else : ?>
                                        <span class="badge badge-keluar rounded-1">Pengeluaran</span>
                                    <?php endif; ?>
                                </td>
                                <td class="fw-semibold">Rp <?= number_format($row['nominal'], 0, ',', '.'); ?></td>
                                <td><?= $row['metode_pembayaran']; ?></td>
                                <td class="text-center">
                                    <img src="uploads/<?= $row['bukti_foto']; ?>" class="img-thumb" alt="Bukti" onclick="zoomFoto('uploads/<?= $row['bukti_foto']; ?>')">
                                </td>
                                <td>
                                    <button class="btn btn-sm btn-hijau" data-bs-toggle="modal" data-bs-target="#modalEdit<?= $row['id_transaksi']; ?>">Edit</button>
                                    <a href="index.php?hapus=<?= $row['id_transaksi']; ?>" class="btn btn-sm btn-pink" onclick="return confirm('Hapus transaksi <?= $row['kode_transaksi']; ?>?')">Delete</a>
                                </td>
                            </tr>

                            <!-- MODAL EDIT DATA -->
                            <div class="modal fade" id="modalEdit<?= $row['id_transaksi']; ?>" tabindex="-1">
                                <div class="modal-dialog">
                                    <div class="modal-content">
                                        <div class="modal-header text-white" style="background-color:#065f46;">
                                            <h6 class="modal-title">Edit Data Transaksi</h6>
                                            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                                        </div>
                                        <form method="POST" enctype="multipart/form-data">
                                            <div class="modal-body">
                                                <input type="hidden" name="id_transaksi" value="<?= $row['id_transaksi']; ?>">
                                                <div class="mb-2">
                                                    <label class="form-label small fw-semibold">Kode Transaksi</label>
                                                    <input type="text" name="kode_transaksi" class="form-control" value="<?= $row['kode_transaksi']; ?>" required>
                                                </div>
                                                <div class="mb-2">
                                                    <label class="form-label small fw-semibold">Tanggal</label>
                                                    <input type="date" name="tanggal" class="form-control" value="<?= $row['tanggal']; ?>" required>
                                                </div>
                                                <div class="mb-2">
                                                    <label class="form-label small fw-semibold">Keterangan</label>
                                                    <input type="text" name="keterangan" class="form-control" value="<?= $row['keterangan']; ?>" required>
                                                </div>
                                                <div class="mb-2">
                                                    <label class="form-label small fw-semibold">Jenis Transaksi</label>
                                                    <select name="jenis_transaksi" class="form-select" required>
                                                        <option value="Pemasukan" <?= $row['jenis_transaksi']=='Pemasukan'?'selected':''; ?>>Pemasukan</option>
                                                        <option value="Pengeluaran" <?= $row['jenis_transaksi']=='Pengeluaran'?'selected':''; ?>>Pengeluaran</option>
                                                    </select>
                                                </div>
                                                <div class="mb-2">
                                                    <label class="form-label small fw-semibold">Nominal (Rp)</label>
                                                    <input type="number" name="nominal" class="form-control" value="<?= $row['nominal']; ?>" required>
                                                </div>
                                                <div class="mb-2">
                                                    <label class="form-label small fw-semibold">Metode Pembayaran</label>
                                                    <select name="metode_pembayaran" class="form-select" required>
                                                        <option value="Tunai" <?= $row['metode_pembayaran']=='Tunai'?'selected':''; ?>>Tunai</option>
                                                        <option value="Transfer BCA" <?= $row['metode_pembayaran']=='Transfer BCA'?'selected':''; ?>>Transfer BCA</option>
                                                        <option value="Transfer BRI" <?= $row['metode_pembayaran']=='Transfer BRI'?'selected':''; ?>>Transfer BRI</option>
                                                        <option value="QRIS" <?= $row['metode_pembayaran']=='QRIS'?'selected':''; ?>>QRIS</option>
                                                        <option value="E-Wallet" <?= $row['metode_pembayaran']=='E-Wallet'?'selected':''; ?>>E-Wallet</option>
                                                    </select>
                                                </div>
                                                <div class="mb-2">
                                                    <label class="form-label small fw-semibold">Ganti Bukti Foto (Opsional)</label>
                                                    <input type="file" name="bukti_foto" class="form-control" accept="image/*">
                                                </div>
                                            </div>
                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-pink-outline" data-bs-dismiss="modal">Batal</button>
                                                <button type="submit" name="update" class="btn btn-hijau">Simpan Perubahan</button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- MODAL TAMBAH DATA -->
<div class="modal fade" id="modalTambah" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header text-white" style="background-color:#db2777;">
                <h6 class="modal-title">Tambah Data Transaksi Baru</h6>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST" enctype="multipart/form-data">
                <div class="modal-body">
                    <div class="mb-2">
                        <label class="form-label small fw-semibold">Kode Transaksi</label>
                        <input type="text" name="kode_transaksi" class="form-control" placeholder="Contoh: TRX-003" required>
                    </div>
                    <div class="mb-2">
                        <label class="form-label small fw-semibold">Tanggal Transaksi</label>
                        <input type="date" name="tanggal" class="form-control" required>
                    </div>
                    <div class="mb-2">
                        <label class="form-label small fw-semibold">Keterangan</label>
                        <input type="text" name="keterangan" class="form-control" placeholder="Contoh: Pembelian Alat Tulis" required>
                    </div>
                    <div class="mb-2">
                        <label class="form-label small fw-semibold">Jenis Transaksi</label>
                        <select name="jenis_transaksi" class="form-select" required>
                            <option value="Pemasukan">Pemasukan</option>
                            <option value="Pengeluaran">Pengeluaran</option>
                        </select>
                    </div>
                    <div class="mb-2">
                        <label class="form-label small fw-semibold">Nominal (Rp)</label>
                        <input type="number" name="nominal" class="form-control" placeholder="Contoh: 150000" required>
                    </div>
                    <div class="mb-2">
                        <label class="form-label small fw-semibold">Metode Pembayaran</label>
                        <select name="metode_pembayaran" class="form-select" required>
                            <option value="Tunai">Tunai</option>
                            <option value="Transfer BCA">Transfer BCA</option>
                            <option value="Transfer BRI">Transfer BRI</option>
                            <option value="QRIS">QRIS</option>
                            <option value="E-Wallet">E-Wallet</option>
                        </select>
                    </div>
                    <div class="mb-2">
                        <label class="form-label small fw-semibold">Upload Bukti Transaksi (Gambar/Struk)</label>
                        <input type="file" name="bukti_foto" class="form-control" accept="image/*" required>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-pink-outline" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" name="simpan" class="btn btn-hijau">Simpan Data</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- MODAL ZOOM GAMBAR BUKTI -->
<div class="modal fade" id="modalZoom" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content" style="background-color:#064e3b; color:#ffffff;">
            <div class="modal-header border-0 py-2">
                <small class="fw-bold">Pratinjau Bukti Transaksi</small>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body text-center p-2">
                <img id="imgPreview" src="" class="img-fluid rounded">
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
function zoomFoto(src) {
    document.getElementById('imgPreview').src = src;
    var modal = new bootstrap.Modal(document.getElementById('modalZoom'));
    modal.show();
}
</script>
</body>
</html>