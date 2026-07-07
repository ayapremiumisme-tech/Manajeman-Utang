<?php
require_once 'config/database.php';
require_once 'includes/functions.php';

$search = isset($_GET['search']) ? $_GET['search'] : '';
$filter_status = isset($_GET['filter_status']) ? $_GET['filter_status'] : '';

$sql = "SELECT u.*, COALESCE(p.total_bayar, 0) as total_bayar
        FROM utang u
        LEFT JOIN (
            SELECT utang_id, SUM(nominal) as total_bayar
            FROM pembayaran
            GROUP BY utang_id
        ) p ON u.id = p.utang_id
        WHERE 1=1";

$params = [];

if ($search) {
    $sql .= " AND (u.nama_pemberi LIKE ? OR u.deskripsi LIKE ?)";
    $params[] = "%$search%";
    $params[] = "%$search%";
}

if ($filter_status) {
    $sql .= " AND u.status = ?";
    $params[] = $filter_status;
}

$sql .= " ORDER BY u.tanggal DESC";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$utang_list = $stmt->fetchAll();

$total_utang = getTotalUtang($pdo);
$total_nominal = getTotalNominal($pdo);
$total_sisa = getTotalSisa($pdo);
$total_lunas = getTotalLunas($pdo);
$total_belum_lunas = getTotalBelumLunas($pdo);

include 'includes/header.php';
?>

<div class="page-header d-flex justify-content-between align-items-center">
    <div>
        <h4><i class="bi bi-speedometer2"></i> Dashboard</h4>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item active">Dashboard</li>
            </ol>
        </nav>
    </div>
</div>

<div class="row">
    <div class="col-xl-2 col-md-4 col-6 mb-3">
        <div class="card card-stat primary">
            <div class="card-body">
                <div class="stat-label">Total Data Utang</div>
                <div class="stat-value"><?= $total_utang ?></div>
            </div>
        </div>
    </div>
    <div class="col-xl-2 col-md-4 col-6 mb-3">
        <div class="card card-stat info">
            <div class="card-body">
                <div class="stat-label">Total Nominal Utang</div>
                <div class="stat-value"><?= rupiah($total_nominal) ?></div>
            </div>
        </div>
    </div>
    <div class="col-xl-2 col-md-4 col-6 mb-3">
        <div class="card card-stat warning">
            <div class="card-body">
                <div class="stat-label">Total Sisa Utang</div>
                <div class="stat-value"><?= rupiah($total_sisa) ?></div>
            </div>
        </div>
    </div>
    <div class="col-xl-2 col-md-4 col-6 mb-3">
        <div class="card card-stat success">
            <div class="card-body">
                <div class="stat-label">Total Sudah Lunas</div>
                <div class="stat-value"><?= $total_lunas ?></div>
            </div>
        </div>
    </div>
    <div class="col-xl-2 col-md-4 col-6 mb-3">
        <div class="card card-stat danger">
            <div class="card-body">
                <div class="stat-label">Total Belum Lunas</div>
                <div class="stat-value"><?= $total_belum_lunas ?></div>
            </div>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <form method="GET" class="row g-2 align-items-end">
            <div class="col-md-5">
                <label class="form-label small">Pencarian Data</label>
                <input type="text" name="search" class="form-control" placeholder="Cari nama pemberi atau deskripsi..." value="<?= htmlspecialchars($search) ?>">
            </div>
            <div class="col-md-3">
                <label class="form-label small">Filter Status</label>
                <select name="filter_status" class="form-select">
                    <option value="">Semua Status</option>
                    <option value="lunas" <?= $filter_status == 'lunas' ? 'selected' : '' ?>>Lunas</option>
                    <option value="belum_lunas" <?= $filter_status == 'belum_lunas' ? 'selected' : '' ?>>Belum Lunas</option>
                </select>
            </div>
            <div class="col-md-4 d-flex gap-2">
                <button type="submit" class="btn btn-primary flex-fill"><i class="bi bi-search"></i> Cari</button>
                <a href="dashboard.php" class="btn btn-secondary flex-fill"><i class="bi bi-arrow-counterclockwise"></i> Reset</a>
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
                        <th>Nama Utang</th>
                        <th>Pinjem</th>
                        <th>Sisa Utang</th>
                        <th>Tanggal</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (count($utang_list) > 0): ?>
                        <?php $no = 1; ?>
                        <?php foreach ($utang_list as $u): ?>
                            <?php $sisa = $u['nominal'] - $u['total_bayar']; ?>
                            <tr>
                                <td><?= $no++ ?></td>
                                <td><?= htmlspecialchars($u['nama_pemberi']) ?></td>
                                <td><?= rupiah($u['nominal']) ?></td>
                                <td><?= rupiah($sisa) ?></td>
                                <td><?= formatDate($u['tanggal']) ?></td>
                                <td>
                                    <?php if ($u['status'] == 'lunas'): ?>
                                        <span class="badge bg-success badge-status">Lunas</span>
                                    <?php else: ?>
                                        <span class="badge bg-warning text-dark badge-status">Belum Lunas</span>
                                    <?php endif; ?>
                                </td>
                                <td class="table-actions">
                                    <a href="data_utang/detail.php?id=<?= $u['id'] ?>" class="btn btn-info btn-sm" title="Detail"><i class="bi bi-eye"></i></a>
                                    <a href="data_utang/edit.php?id=<?= $u['id'] ?>" class="btn btn-warning btn-sm" title="Edit"><i class="bi bi-pencil"></i></a>
                                    <a href="pembayaran/tambah.php?utang_id=<?= $u['id'] ?>" class="btn btn-success btn-sm" title="Tambah Pembayaran"><i class="bi bi-cash"></i></a>
                                    <a href="data_utang/hapus.php?id=<?= $u['id'] ?>" class="btn btn-danger btn-sm btn-delete" title="Hapus"><i class="bi bi-trash"></i></a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="7" class="text-center py-4 text-muted">Tidak ada data utang.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <!-- Mobile Cards -->
        <div class="data-card-list p-3">
            <?php if (count($utang_list) > 0): ?>
                <?php foreach ($utang_list as $u): ?>
                    <?php $sisa = $u['nominal'] - $u['total_bayar']; ?>
                    <div class="data-card" onclick="location.href='data_utang/detail.php?id=<?= $u['id'] ?>'">
                        <div class="card-top">
                            <div class="card-title-text"><?= htmlspecialchars($u['nama_pemberi']) ?></div>
                            <div class="card-amount"><?= rupiah($u['nominal']) ?></div>
                        </div>
                        <div class="card-details">
                            <span class="card-detail-item">
                                <i class="bi bi-cash-stack"></i> Sisa: <?= rupiah($sisa) ?>
                            </span>
                            <span class="card-detail-item">
                                <i class="bi bi-calendar3"></i> <?= formatDate($u['tanggal']) ?>
                            </span>
                            <?php if ($u['status'] == 'lunas'): ?>
                                <span class="badge bg-success">Lunas</span>
                            <?php else: ?>
                                <span class="badge bg-warning text-dark">Belum Lunas</span>
                            <?php endif; ?>
                        </div>
                        <div class="card-actions">
                            <a href="data_utang/detail.php?id=<?= $u['id'] ?>" class="btn btn-info btn-sm"><i class="bi bi-eye"></i> Detail</a>
                            <a href="data_utang/edit.php?id=<?= $u['id'] ?>" class="btn btn-warning btn-sm"><i class="bi bi-pencil"></i> Edit</a>
                            <a href="pembayaran/tambah.php?utang_id=<?= $u['id'] ?>" class="btn btn-success btn-sm"><i class="bi bi-cash"></i> Bayar</a>
                            <a href="data_utang/hapus.php?id=<?= $u['id'] ?>" class="btn btn-danger btn-sm btn-delete"><i class="bi bi-trash"></i></a>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="text-center py-4 text-muted">Tidak ada data utang.</div>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
