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

// Hapus file bukti pembayaran terkait
$stmt = $pdo->prepare("SELECT bukti FROM pembayaran WHERE utang_id = ? AND bukti IS NOT NULL");
$stmt->execute([$id]);
$files = $stmt->fetchAll();
foreach ($files as $f) {
    $filepath = '../assets/uploads/' . $f['bukti'];
    if (file_exists($filepath)) {
        unlink($filepath);
    }
}

$stmt = $pdo->prepare("DELETE FROM utang WHERE id = ?");
$stmt->execute([$id]);

header('Location: index.php?success=Data utang beserta riwayat pembayaran berhasil dihapus');
exit;
?>
