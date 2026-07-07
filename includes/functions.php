<?php
function rupiah($angka) {
    return 'Rp ' . number_format($angka, 0, ',', '.');
}

function formatDate($tanggal) {
    return date('d/m/Y', strtotime($tanggal));
}

function getTotalUtang($pdo) {
    $stmt = $pdo->query("SELECT COUNT(*) FROM utang");
    return $stmt->fetchColumn();
}

function getTotalNominal($pdo) {
    $stmt = $pdo->query("SELECT COALESCE(SUM(nominal), 0) FROM utang");
    return $stmt->fetchColumn();
}

function getTotalSisa($pdo) {
    $stmt = $pdo->query("
        SELECT COALESCE(SUM(u.nominal - COALESCE(p.total_bayar, 0)), 0)
        FROM utang u
        LEFT JOIN (
            SELECT utang_id, SUM(nominal) as total_bayar
            FROM pembayaran
            GROUP BY utang_id
        ) p ON u.id = p.utang_id
    ");
    return $stmt->fetchColumn();
}

function getTotalLunas($pdo) {
    $stmt = $pdo->query("SELECT COUNT(*) FROM utang WHERE status = 'lunas'");
    return $stmt->fetchColumn();
}

function getTotalBelumLunas($pdo) {
    $stmt = $pdo->query("SELECT COUNT(*) FROM utang WHERE status = 'belum_lunas'");
    return $stmt->fetchColumn();
}

function getSisaUtang($pdo, $utang_id) {
    $stmt = $pdo->prepare("SELECT COALESCE(SUM(nominal), 0) FROM pembayaran WHERE utang_id = ?");
    $stmt->execute([$utang_id]);
    $total_bayar = $stmt->fetchColumn();

    $stmt = $pdo->prepare("SELECT nominal FROM utang WHERE id = ?");
    $stmt->execute([$utang_id]);
    $nominal = $stmt->fetchColumn();

    return $nominal - $total_bayar;
}

function updateStatusUtang($pdo, $utang_id) {
    $sisa = getSisaUtang($pdo, $utang_id);
    $status = ($sisa <= 0) ? 'lunas' : 'belum_lunas';
    $stmt = $pdo->prepare("UPDATE utang SET status = ? WHERE id = ?");
    $stmt->execute([$status, $utang_id]);
}
?>
