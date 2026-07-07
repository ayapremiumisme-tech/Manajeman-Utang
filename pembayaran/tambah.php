<?php
require_once '../config/database.php';
require_once '../includes/functions.php';

$utang_id = isset($_GET['utang_id']) ? (int)$_GET['utang_id'] : 0;

$stmt = $pdo->prepare("SELECT * FROM utang WHERE id = ?");
$stmt->execute([$utang_id]);
$utang = $stmt->fetch();

if (!$utang) {
    header('Location: riwayat.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nominal = str_replace(['.', ','], ['', ''], $_POST['nominal']);
    $tanggal = $_POST['tanggal'];
    $catatan = $_POST['catatan'];
    $bukti = null;

    if (isset($_FILES['bukti']) && $_FILES['bukti']['error'] == 0) {
        $allowed = ['jpg', 'jpeg', 'png', 'gif', 'pdf'];
        $filename = $_FILES['bukti']['name'];
        $ext = strtolower(pathinfo($filename, PATHINFO_EXTENSION));

        if (in_array($ext, $allowed)) {
            $newname = time() . '_' . str_replace(' ', '_', $filename);
            move_uploaded_file($_FILES['bukti']['tmp_name'], '../assets/uploads/' . $newname);
            $bukti = $newname;
        }
    }

    $stmt = $pdo->prepare("INSERT INTO pembayaran (utang_id, nominal, tanggal, catatan, bukti) VALUES (?, ?, ?, ?, ?)");
    $stmt->execute([$utang_id, $nominal, $tanggal, $catatan, $bukti]);

    updateStatusUtang($pdo, $utang_id);

    header('Location: ../data_utang/detail.php?id=' . $utang_id . '&success=Pembayaran berhasil ditambahkan');
    exit;
}

include '../includes/header.php';
?>

<div class="page-header d-flex justify-content-between align-items-center">
    <div>
        <h4><i class="bi bi-cash"></i> Tambah Pembayaran (Cicilan)</h4>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="../dashboard.php">Dashboard</a></li>
                <li class="breadcrumb-item"><a href="../data_utang/index.php">Data Utang</a></li>
                <li class="breadcrumb-item"><a href="../data_utang/detail.php?id=<?= $utang_id ?>">Detail</a></li>
                <li class="breadcrumb-item active">Tambah Pembayaran</li>
            </ol>
        </nav>
    </div>
</div>

<div class="card">
    <div class="card-header flex-wrap">
        <span><i class="bi bi-info-circle"></i> Pembayaran untuk: <strong><?= htmlspecialchars($utang['nama_pemberi']) ?></strong></span>
        <span>Sisa Utang: <strong><?= rupiah(getSisaUtang($pdo, $utang_id)) ?></strong></span>
    </div>
    <div class="card-body">
        <form method="POST" enctype="multipart/form-data" class="row g-3">
            <div class="col-md-6">
                <label class="form-label">Nominal Pembayaran <span class="text-danger">*</span></label>
                <input type="text" name="nominal" class="form-control" required placeholder="Masukkan nominal" oninput="this.value = this.value.replace(/[^0-9]/g, '')">
            </div>
            <div class="col-md-6">
                <label class="form-label">Tanggal Pembayaran <span class="text-danger">*</span></label>
                <input type="date" name="tanggal" class="form-control" required value="<?= date('Y-m-d') ?>">
            </div>
            <div class="col-md-12">
                <label class="form-label">Catatan</label>
                <textarea name="catatan" class="form-control" rows="2" placeholder="Catatan pembayaran (opsional)"></textarea>
            </div>
            <div class="col-md-12">
                <label class="form-label">Bukti Pembayaran <small class="text-muted">(Opsional)</small></label>
                <input type="file" name="bukti" class="form-control" accept=".jpg,.jpeg,.png,.gif,.pdf">
                <small class="text-muted">Format: JPG, PNG, GIF, PDF. Maksimal 2MB.</small>
            </div>
            <div class="col-12">
                <button type="submit" class="btn btn-primary"><i class="bi bi-save"></i> Simpan Pembayaran</button>
                <a href="../data_utang/detail.php?id=<?= $utang_id ?>" class="btn btn-secondary"><i class="bi bi-arrow-left"></i> Kembali</a>
            </div>
        </form>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
