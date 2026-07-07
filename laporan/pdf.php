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

$total_nominal = 0;
$total_sisa = 0;
foreach ($utang_list as $u) {
    $total_nominal += $u['nominal'];
    $total_sisa += ($u['nominal'] - $u['total_bayar']);
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Utang - PDF</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            font-size: 12px;
            color: #333;
        }
        h2 {
            text-align: center;
            margin-bottom: 5px;
        }
        .subtitle {
            text-align: center;
            color: #666;
            margin-bottom: 20px;
            font-size: 11px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }
        table th, table td {
            border: 1px solid #999;
            padding: 5px 8px;
            text-align: left;
        }
        table th {
            background-color: #4e73df;
            color: #fff;
            font-size: 11px;
        }
        table td {
            font-size: 11px;
        }
        .text-right {
            text-align: right;
        }
        .text-center {
            text-align: center;
        }
        .footer {
            text-align: center;
            font-size: 10px;
            color: #999;
            margin-top: 30px;
        }
        .summary {
            margin-bottom: 15px;
            font-size: 11px;
        }
        .summary strong {
            display: inline-block;
            min-width: 150px;
        }
        @media print {
            .no-print {
                display: none;
            }
        }
    </style>
</head>
<body>
    <h2>LAPORAN DATA UTANG</h2>
    <p class="subtitle">Dicetak pada: <?= date('d/m/Y H:i:s') ?></p>

    <div class="summary">
        <strong>Total Data Utang:</strong> <?= count($utang_list) ?><br>
        <strong>Total Nominal:</strong> <?= rupiah($total_nominal) ?><br>
        <strong>Total Sisa Utang:</strong> <?= rupiah($total_sisa) ?><br>
        <?php if ($search): ?>
            <strong>Pencarian:</strong> <?= htmlspecialchars($search) ?><br>
        <?php endif; ?>
        <?php if ($filter_status): ?>
            <strong>Filter Status:</strong> <?= ucfirst($filter_status) ?><br>
        <?php endif; ?>
    </div>

    <table>
        <thead>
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
                        <td class="text-center"><?= $no++ ?></td>
                        <td><?= htmlspecialchars($u['nama_pemberi']) ?></td>
                        <td class="text-right"><?= number_format($u['nominal'], 0, ',', '.') ?></td>
                        <td class="text-right"><?= number_format($u['total_bayar'], 0, ',', '.') ?></td>
                        <td class="text-right"><?= number_format($sisa, 0, ',', '.') ?></td>
                        <td class="text-center"><?= date('d/m/Y', strtotime($u['tanggal'])) ?></td>
                        <td class="text-center"><?= ucfirst($u['status']) ?></td>
                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr>
                    <td colspan="7" class="text-center">Tidak ada data.</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>

    <div class="no-print" style="text-align:center;margin-top:20px;">
        <button onclick="window.print()" style="padding:8px 20px;background:#4e73df;color:#fff;border:none;border-radius:5px;cursor:pointer;">
            Cetak / Simpan PDF
        </button>
        <a href="../dashboard.php" style="padding:8px 20px;background:#6c757d;color:#fff;text-decoration:none;border-radius:5px;margin-left:10px;">Kembali</a>
    </div>

    <div class="footer">Dicetak dari Aplikasi Manajemen Utang</div>

    <script>
        window.onload = function() {
            var params = new URLSearchParams(window.location.search);
            if (params.get('print') === '1') {
                window.print();
            }
        };
    </script>
</body>
</html>
