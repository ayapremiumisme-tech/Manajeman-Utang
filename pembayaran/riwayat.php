<?php
require_once '../config/database.php';
require_once '../includes/functions.php';

$search = isset($_GET['search']) ? $_GET['search'] : '';

$sql = "SELECT p.*, u.nama_pemberi
        FROM pembayaran p
        JOIN utang u ON p.utang_id = u.id
        WHERE 1=1";

$params = [];

if ($search) {
    $sql .= " AND u.nama_pemberi LIKE ?";
    $params[] = "%$search%";
}

$sql .= " ORDER BY p.tanggal DESC, p.created_at DESC";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$pembayaran_list = $stmt->fetchAll();

include '../includes/header.php';
?>

<div class="page-header d-flex justify-content-between align-items-center">
    <div>
        <h4><i class="bi bi-clock-history"></i> Riwayat Cicilan</h4>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="../dashboard.php">Dashboard</a></li>
                <li class="breadcrumb-item active">Riwayat Cicilan</li>
            </ol>
        </nav>
    </div>
</div>

<?php if (isset($_GET['success'])): ?>
    <div class="alert alert-success alert-dismissible fade show">
        <i class="bi bi-check-circle"></i> <?= htmlspecialchars($_GET['success']) ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>

<div class="card">
    <div class="card-header">
        <form method="GET" class="row g-2 align-items-end">
            <div class="col-12 col-md-7">
                <label class="form-label small">Pencarian</label>
                <input type="text" name="search" class="form-control" placeholder="Cari berdasarkan nama pemberi..." value="<?= htmlspecialchars($search) ?>">
            </div>
            <div class="col-12 col-md-5 d-flex gap-2">
                <button type="submit" class="btn btn-primary flex-fill"><i class="bi bi-search"></i> Cari</button>
                <a href="riwayat.php" class="btn btn-secondary flex-fill"><i class="bi bi-arrow-counterclockwise"></i> Reset</a>
            </div>
        </form>
    </div>
    <div class="card-body p-0">
        <!-- Desktop Table -->
        <div class="table-responsive desktop-table">
            <table class="table table-hover table-striped mb-0">
                <thead class="table-primary">
                    <tr>
                        <th>No</th>
                        <th>Nama Pemberi</th>
                        <th>Nominal</th>
                        <th>Tanggal</th>
                        <th>Catatan</th>
                        <th>Bukti</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (count($pembayaran_list) > 0): ?>
                        <?php $no = 1; ?>
                        <?php foreach ($pembayaran_list as $p): ?>
                        <tr>
                            <td><?= $no++ ?></td>
                            <td><a href="../data_utang/detail.php?id=<?= $p['utang_id'] ?>"><?= htmlspecialchars($p['nama_pemberi']) ?></a></td>
                            <td><?= rupiah($p['nominal']) ?></td>
                            <td><?= formatDate($p['tanggal']) ?></td>
                            <td><?= htmlspecialchars($p['catatan']) ?: '-' ?></td>
                            <td>
                                <?php if ($p['bukti']): ?>
                                    <a href="../assets/uploads/<?= htmlspecialchars($p['bukti']) ?>" target="_blank" class="btn btn-sm btn-outline-info"><i class="bi bi-eye"></i> Lihat</a>
                                <?php else: ?>
                                    -
                                <?php endif; ?>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="6" class="text-center py-4 text-muted">Belum ada riwayat pembayaran.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <!-- Mobile Cards -->
        <div class="data-card-list p-3">
            <?php if (count($pembayaran_list) > 0): ?>
                <?php foreach ($pembayaran_list as $p): ?>
                    <div class="data-card" onclick="location.href='../data_utang/detail.php?id=<?= $p['utang_id'] ?>'">
                        <div class="card-top">
                            <div class="card-title-text"><?= htmlspecialchars($p['nama_pemberi']) ?></div>
                            <div class="card-amount"><?= rupiah($p['nominal']) ?></div>
                        </div>
                        <div class="card-details">
                            <span class="card-detail-item">
                                <i class="bi bi-calendar3"></i> <?= formatDate($p['tanggal']) ?>
                            </span>
                            <?php if ($p['catatan']): ?>
                                <span class="card-detail-item">
                                    <i class="bi bi-chat-dots"></i> <?= htmlspecialchars($p['catatan']) ?>
                                </span>
                            <?php endif; ?>
                            <?php if ($p['bukti']): ?>
                                <span class="card-detail-item">
                                    <i class="bi bi-paperclip"></i> Ada bukti
                                </span>
                            <?php endif; ?>
                        </div>
                        <div class="card-actions">
                            <a href="../data_utang/detail.php?id=<?= $p['utang_id'] ?>" class="btn btn-info btn-sm"><i class="bi bi-eye"></i> Detail</a>
                            <?php if ($p['bukti']): ?>
                                <a href="../assets/uploads/<?= htmlspecialchars($p['bukti']) ?>" target="_blank" class="btn btn-outline-info btn-sm"><i class="bi bi-paperclip"></i> Bukti</a>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="text-center py-4 text-muted">Belum ada riwayat pembayaran.</div>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
