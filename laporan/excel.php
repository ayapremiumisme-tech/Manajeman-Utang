<?php
require_once '../includes/auth.php';
require_once '../config/database.php';
require_once '../includes/functions.php';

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

if (isset($_GET['export']) && $_GET['export'] == 'excel') {
    header('Content-Type: application/vnd.ms-excel');
    header('Content-Disposition: attachment; filename="Laporan_Utang_' . date('Ymd') . '.xls"');
    header('Cache-Control: max-age=0');

    echo '<html xmlns:o="urn:schemas-microsoft-com:office:office" xmlns:x="urn:schemas-microsoft-com:office:excel" xmlns="http://www.w3.org/TR/REC-html40">';
    echo '<head><meta charset="UTF-8"><!--[if gte mso 9]><xml><x:ExcelWorkbook><x:ExcelWorksheets><x:ExcelWorksheet><x:Name>Laporan Utang</x:Name></x:ExcelWorksheet></x:ExcelWorksheets></x:ExcelWorkbook></xml><![endif]--></head>';
    echo '<body>';
    echo '<table border="1">';
    echo '<tr style="background-color:#4e73df;color:#fff;">';
    echo '<th>No</th><th>Nama Pemberi</th><th>Nominal</th><th>Terbayar</th><th>Sisa Utang</th><th>Tanggal</th><th>Status</th><th>Deskripsi</th>';
    echo '</tr>';

    $no = 1;
    foreach ($utang_list as $u) {
        $sisa = $u['nominal'] - $u['total_bayar'];
        echo '<tr>';
        echo '<td>' . $no++ . '</td>';
        echo '<td>' . htmlspecialchars($u['nama_pemberi']) . '</td>';
        echo '<td>' . $u['nominal'] . '</td>';
        echo '<td>' . $u['total_bayar'] . '</td>';
        echo '<td>' . $sisa . '</td>';
        echo '<td>' . $u['tanggal'] . '</td>';
        echo '<td>' . ucfirst($u['status']) . '</td>';
        echo '<td>' . htmlspecialchars($u['deskripsi']) . '</td>';
        echo '</tr>';
    }

    echo '</table>';
    echo '</body></html>';
    exit;
}

include '../includes/header.php';
?>

<div class="page-header d-flex justify-content-between align-items-center">
    <div>
        <h4><i class="bi bi-file-earmark-bar-graph"></i> Laporan Export Excel</h4>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="../dashboard.php">Dashboard</a></li>
                <li class="breadcrumb-item active">Laporan Excel</li>
            </ol>
        </nav>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <form method="GET" class="row g-2 align-items-end">
            <div class="col-md-5">
                <label class="form-label small">Pencarian</label>
                <input type="text" name="search" class="form-control" placeholder="Cari nama pemberi..." value="<?= htmlspecialchars($search) ?>">
            </div>
            <div class="col-md-3">
                <label class="form-label small">Filter Status</label>
                <select name="filter_status" class="form-select">
                    <option value="">Semua</option>
                    <option value="lunas" <?= $filter_status == 'lunas' ? 'selected' : '' ?>>Lunas</option>
                    <option value="belum_lunas" <?= $filter_status == 'belum_lunas' ? 'selected' : '' ?>>Belum Lunas</option>
                </select>
            </div>
            <div class="col-md-4 d-flex gap-2">
                <button type="submit" class="btn btn-primary flex-fill"><i class="bi bi-search"></i> Tampilkan</button>
                <a href="excel.php?export=excel&search=<?= urlencode($search) ?>&filter_status=<?= urlencode($filter_status) ?>" class="btn btn-success flex-fill"><i class="bi bi-file-earmark-excel"></i> Export Excel</a>
            </div>
        </form>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive desktop-table">
            <table class="table table-hover table-striped mb-0">
                <thead class="table-primary">
                    <tr>
                        <th>No</th>
                        <th>Nama Pemberi</th>
                        <th>Nominal</th>
                        <th>Terbayar</th>
                        <th>Sisa Utang</th>
                        <th>Tanggal</th>
                        <th>Status</th>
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
                                <td><?= rupiah($u['total_bayar']) ?></td>
                                <td><?= rupiah($sisa) ?></td>
                                <td><?= formatDate($u['tanggal']) ?></td>
                                <td>
                                    <?php if ($u['status'] == 'lunas'): ?>
                                        <span class="badge bg-success">Lunas</span>
                                    <?php else: ?>
                                        <span class="badge bg-warning text-dark">Belum Lunas</span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="7" class="text-center py-4 text-muted">Tidak ada data.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
        <div class="data-card-list p-3">
            <?php if (count($utang_list) > 0): ?>
                <?php foreach ($utang_list as $u): ?>
                    <?php $sisa = $u['nominal'] - $u['total_bayar']; ?>
                    <div class="data-card">
                        <div class="card-top">
                            <div class="card-title-text"><?= htmlspecialchars($u['nama_pemberi']) ?></div>
                            <div class="card-amount"><?= rupiah($u['nominal']) ?></div>
                        </div>
                        <div class="card-details">
                            <span class="card-detail-item"><i class="bi bi-cash-stack"></i> Terbayar: <?= rupiah($u['total_bayar']) ?></span>
                            <span class="card-detail-item"><i class="bi bi-clock"></i> Sisa: <?= rupiah($sisa) ?></span>
                            <span class="card-detail-item"><i class="bi bi-calendar3"></i> <?= formatDate($u['tanggal']) ?></span>
                            <?php if ($u['status'] == 'lunas'): ?>
                                <span class="badge bg-success">Lunas</span>
                            <?php else: ?>
                                <span class="badge bg-warning text-dark">Belum Lunas</span>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="text-center py-4 text-muted">Tidak ada data.</div>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
