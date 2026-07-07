<?php
require_once '../config/database.php';
require_once '../includes/functions.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

$stmt = $pdo->prepare("SELECT * FROM utang WHERE id = ?");
$stmt->execute([$id]);
$utang = $stmt->fetch();

if (!$utang) {
    header('Location: index.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nama_pemberi = $_POST['nama_pemberi'];
    $nominal = str_replace(['.', ','], ['', ''], $_POST['nominal']);
    $deskripsi = $_POST['deskripsi'];
    $tanggal = $_POST['tanggal'];
    $status = $_POST['status'];

    $stmt = $pdo->prepare("UPDATE utang SET nama_pemberi = ?, nominal = ?, deskripsi = ?, tanggal = ?, status = ? WHERE id = ?");
    $stmt->execute([$nama_pemberi, $nominal, $deskripsi, $tanggal, $status, $id]);

    header('Location: index.php?success=Data utang berhasil diperbarui');
    exit;
}

include '../includes/header.php';
?>

<div class="page-header d-flex justify-content-between align-items-center">
    <div>
        <h4><i class="bi bi-pencil"></i> Edit Data Utang</h4>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="../dashboard.php">Dashboard</a></li>
                <li class="breadcrumb-item"><a href="index.php">Data Utang</a></li>
                <li class="breadcrumb-item active">Edit</li>
            </ol>
        </nav>
    </div>
</div>

<div class="card">
    <div class="card-body">
        <form method="POST" class="row g-3">
            <div class="col-md-6">
                <label class="form-label">Nama Pemberi Utang <span class="text-danger">*</span></label>
                <input type="text" name="nama_pemberi" class="form-control" required value="<?= htmlspecialchars($utang['nama_pemberi']) ?>">
            </div>
            <div class="col-md-6">
                <label class="form-label">Nominal Utang <span class="text-danger">*</span></label>
                <input type="text" name="nominal" class="form-control" required value="<?= $utang['nominal'] ?>" oninput="this.value = this.value.replace(/[^0-9]/g, '')">
            </div>
            <div class="col-md-6">
                <label class="form-label">Tanggal Utang <span class="text-danger">*</span></label>
                <input type="date" name="tanggal" class="form-control" required value="<?= $utang['tanggal'] ?>">
            </div>
            <div class="col-md-6">
                <label class="form-label">Status</label>
                <select name="status" class="form-select">
                    <option value="belum_lunas" <?= $utang['status'] == 'belum_lunas' ? 'selected' : '' ?>>Belum Lunas</option>
                    <option value="lunas" <?= $utang['status'] == 'lunas' ? 'selected' : '' ?>>Lunas</option>
                </select>
            </div>
            <div class="col-md-12">
                <label class="form-label">Deskripsi</label>
                <textarea name="deskripsi" class="form-control" rows="3"><?= htmlspecialchars($utang['deskripsi']) ?></textarea>
            </div>
            <div class="col-12">
                <button type="submit" class="btn btn-primary"><i class="bi bi-save"></i> Simpan Perubahan</button>
                <a href="index.php" class="btn btn-secondary"><i class="bi bi-arrow-left"></i> Kembali</a>
            </div>
        </form>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
