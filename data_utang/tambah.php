<?php
require_once '../config/database.php';
require_once '../includes/functions.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nama_pemberi = $_POST['nama_pemberi'];
    $nominal = str_replace(['.', ','], ['', ''], $_POST['nominal']);
    $deskripsi = $_POST['deskripsi'];
    $tanggal = $_POST['tanggal'];

    $stmt = $pdo->prepare("INSERT INTO utang (nama_pemberi, nominal, deskripsi, tanggal) VALUES (?, ?, ?, ?)");
    $stmt->execute([$nama_pemberi, $nominal, $deskripsi, $tanggal]);

    header('Location: index.php?success=Data utang berhasil ditambahkan');
    exit;
}

include '../includes/header.php';
?>

<div class="page-header d-flex justify-content-between align-items-center">
    <div>
        <h4><i class="bi bi-plus-lg"></i> Tambah Data Utang</h4>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="../dashboard.php">Dashboard</a></li>
                <li class="breadcrumb-item"><a href="index.php">Data Utang</a></li>
                <li class="breadcrumb-item active">Tambah</li>
            </ol>
        </nav>
    </div>
</div>

<div class="card">
    <div class="card-body">
        <form method="POST" class="row g-3">
            <div class="col-md-6">
                <label class="form-label">Nama Pemberi Utang <span class="text-danger">*</span></label>
                <input type="text" name="nama_pemberi" class="form-control" required placeholder="Masukkan nama pemberi utang">
            </div>
            <div class="col-md-6">
                <label class="form-label">Nominal Utang <span class="text-danger">*</span></label>
                <input type="text" name="nominal" class="form-control" required placeholder="Contoh: 1000000" oninput="this.value = this.value.replace(/[^0-9]/g, '')">
                <small class="text-muted">Masukkan angka saja (tanpa titik atau koma)</small>
            </div>
            <div class="col-md-6">
                <label class="form-label">Tanggal Utang <span class="text-danger">*</span></label>
                <input type="date" name="tanggal" class="form-control" required value="<?= date('Y-m-d') ?>">
            </div>
            <div class="col-md-12">
                <label class="form-label">Deskripsi</label>
                <textarea name="deskripsi" class="form-control" rows="3" placeholder="Deskripsi utang (opsional)"></textarea>
            </div>
            <div class="col-12">
                <button type="submit" class="btn btn-primary"><i class="bi bi-save"></i> Simpan</button>
                <a href="index.php" class="btn btn-secondary"><i class="bi bi-arrow-left"></i> Kembali</a>
            </div>
        </form>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
