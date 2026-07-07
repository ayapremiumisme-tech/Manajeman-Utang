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

$stmt = $pdo->prepare("SELECT * FROM pembayaran WHERE utang_id = ? ORDER BY tanggal DESC");
$stmt->execute([$id]);
$pembayaran_list = $stmt->fetchAll();

$total_bayar = 0;
foreach ($pembayaran_list as $p) {
    $total_bayar += $p['nominal'];
}
$sisa = $utang['nominal'] - $total_bayar;

include '../includes/header.php';
?>

<div class="page-header d-flex justify-content-between align-items-center">
    <div>
        <h4><i class="bi bi-eye"></i> Detail Utang</h4>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="../dashboard.php">Dashboard</a></li>
                <li class="breadcrumb-item"><a href="index.php">Data Utang</a></li>
                <li class="breadcrumb-item active">Detail</li>
            </ol>
        </nav>
    </div>
    <div>
        <a href="edit.php?id=<?= $utang['id'] ?>" class="btn btn-warning"><i class="bi bi-pencil"></i> Edit</a>
        <a href="../pembayaran/tambah.php?utang_id=<?= $utang['id'] ?>" class="btn btn-success"><i class="bi bi-cash"></i> Tambah Pembayaran</a>
    </div>
</div>

<div class="row">
    <div class="col-md-6">
        <div class="card">
            <div class="card-header"><i class="bi bi-info-circle"></i> Informasi Utang</div>
            <div class="card-body">
                <table class="table table-borderless detail-info-table">
                    <tr>
                        <td style="width: 140px;"><strong>Nama Pemberi</strong></td>
                        <td><?= htmlspecialchars($utang['nama_pemberi']) ?></td>
                    </tr>
                    <tr>
                        <td><strong>Nominal</strong></td>
                        <td><?= rupiah($utang['nominal']) ?></td>
                    </tr>
                    <tr>
                        <td><strong>Total Dibayar</strong></td>
                        <td><?= rupiah($total_bayar) ?></td>
                    </tr>
                    <tr>
                        <td><strong>Sisa Utang</strong></td>
                        <td><?= rupiah($sisa) ?></td>
                    </tr>
                    <tr>
                        <td><strong>Tanggal</strong></td>
                        <td><?= formatDate($utang['tanggal']) ?></td>
                    </tr>
                    <tr>
                        <td><strong>Status</strong></td>
                        <td>
                            <?php if ($utang['status'] == 'lunas'): ?>
                                <span class="badge bg-success">Lunas</span>
                            <?php else: ?>
                                <span class="badge bg-warning text-dark">Belum Lunas</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php if ($utang['deskripsi']): ?>
                    <tr>
                        <td><strong>Deskripsi</strong></td>
                        <td><?= nl2br(htmlspecialchars($utang['deskripsi'])) ?></td>
                    </tr>
                    <?php endif; ?>
                </table>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span><i class="bi bi-clock-history"></i> Riwayat Pembayaran</span>
                <a href="../pembayaran/tambah.php?utang_id=<?= $utang['id'] ?>" class="btn btn-success btn-sm"><i class="bi bi-plus"></i> Tambah</a>
            </div>
            <div class="card-body p-0">
                <?php if (count($pembayaran_list) > 0): ?>
                    <!-- Desktop Table -->
                    <div class="table-responsive desktop-table">
                        <table class="table table-sm mb-0">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Nominal</th>
                                    <th>Tanggal</th>
                                    <th>Catatan</th>
                                    <th>Bukti</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php $no = 1; ?>
                                <?php foreach ($pembayaran_list as $p): ?>
                                <tr>
                                    <td><?= $no++ ?></td>
                                    <td><?= rupiah($p['nominal']) ?></td>
                                    <td><?= formatDate($p['tanggal']) ?></td>
                                    <td><?= htmlspecialchars($p['catatan']) ?: '-' ?></td>
                                    <td>
                                        <?php if ($p['bukti']): ?>
                                            <a href="../assets/uploads/<?= htmlspecialchars($p['bukti']) ?>" target="_blank" class="btn btn-sm btn-outline-info"><i class="bi bi-eye"></i></a>
                                        <?php else: ?>
                                            -
                                        <?php endif; ?>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>

                    <!-- Mobile Cards -->
                    <div class="data-card-list p-3">
                        <?php foreach ($pembayaran_list as $p): ?>
                            <div class="data-card">
                                <div class="card-top">
                                    <div class="card-title-text">Pembayaran</div>
                                    <div class="card-amount"><?= rupiah($p['nominal']) ?></div>
                                </div>
                                <div class="card-details">
                                    <span class="card-detail-item">
                                        <i class="bi bi-calendar3"></i> <?= formatDate($p['tanggal']) ?>
                                    </span>
                                    <span class="card-detail-item">
                                        <i class="bi bi-chat-dots"></i> <?= htmlspecialchars($p['catatan']) ?: '-' ?>
                                    </span>
                                </div>
                                <div class="card-actions">
                                    <?php if ($p['bukti']): ?>
                                        <a href="../assets/uploads/<?= htmlspecialchars($p['bukti']) ?>" target="_blank" class="btn btn-outline-info btn-sm"><i class="bi bi-eye"></i> Lihat Bukti</a>
                                    <?php endif; ?>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php else: ?>
                    <p class="text-muted text-center mb-0 p-3">Belum ada pembayaran.</p>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
