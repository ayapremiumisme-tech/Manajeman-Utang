<?php
include 'includes/header.php';
?>

<div class="page-header">
    <div>
        <h4><i class="bi bi-info-circle"></i> Tentang Aplikasi</h4>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="dashboard.php">Dashboard</a></li>
                <li class="breadcrumb-item active">Tentang</li>
            </ol>
        </nav>
    </div>
</div>

<div class="card">
    <div class="card-header"><i class="bi bi-info-circle"></i> Informasi Aplikasi</div>
    <div class="card-body">
        <div class="text-center mb-4">
            <i class="bi bi-wallet2" style="font-size: 3rem; color: var(--accent-purple);"></i>
            <h5 class="mt-2">Aplikasi Pencatatan Manajeman Utang</h5>
            <p style="max-width: 600px; margin: 0 auto;">
                Aplikasi ini dirancang untuk mencatat dan mengelola seluruh data utang dengan mudah dan terstruktur.
                Dibuat dengan antarmuka modern dan gelap yang nyaman digunakan setiap hari.
            </p>
        </div>

        <hr>

        <h6><i class="bi bi-info-circle"></i> Tentang Aplikasi</h6>
        <p>
            Aplikasi Manajeman Utang adalah sebuah sistem pencatatan utang berbasis web yang dibangun menggunakan
            PHP dan MySQL. Aplikasi ini memudahkan pengguna untuk mencatat setiap utang,
            mencatat pembayaran cicilan, melihat riwayat pembayaran, serta mengekspor laporan ke Excel atau mencetaknya
            dalam format PDF.
        </p>
        <p>
            Dengan tampilan modern bertema gelap (dark theme), aplikasi ini memberikan pengalaman pengguna yang nyaman
            dan elegan. Setiap fitur dirancang sederhana namun fungsional agar pencatatan utang menjadi lebih teratur
            dan mudah dilacak.
        </p>

        <hr>

        <h6><i class="bi bi-star"></i> Fitur Aplikasi:</h6>
        <div class="row">
            <div class="col-md-6">
                <ul>
                    <li><strong>Dashboard</strong> Ringkasan lengkap: total data utang, total nominal, total sisa utang, jumlah yang sudah lunas, dan yang belum lunas.</li>
                    <li><strong>Pencarian & Filter</strong> Cari data utang berdasarkan nama atau deskripsi, filter berdasarkan status lunas/belum lunas.</li>
                    <li><strong>Data Utang</strong> Tambah, lihat detail, edit, dan hapus data utang dengan mudah.</li>
                </ul>
            </div>
            <div class="col-md-6">
                <ul>
                    <li><strong>Pembayaran Cicilan</strong> Catat setiap pembayaran cicilan lengkap dengan tanggal, nominal, catatan, dan bukti pembayaran (opsional).</li>
                    <li><strong>Riwayat Pembayaran</strong> Lihat seluruh riwayat pembayaran yang pernah dilakukan, lengkap dengan bukti upload.</li>
                    <li><strong>Laporan</strong> Export data utang ke Excel untuk pengolahan lebih lanjut, atau cetak PDF untuk arsip.</li>
                </ul>
            </div>
        </div>

        <hr>

        <h6><i class="bi bi-gear"></i> Cara Menggunakan:</h6>
        <ol>
            <li><strong>Tambah Data Utang</strong> Masukkan data utang baru melalui menu Data Utang &rarr; Tambah Data Utang. Isi nama pemberi, nominal, tanggal, dan deskripsi.</li>
            <li><strong>Catat Pembayaran</strong> Setelah utang tercatat, buka detail utang lalu klik "Tambah Pembayaran" untuk mencatat cicilan. Bisa upload bukti bayar.</li>
            <li><strong>Pantau Status</strong> Status utang akan berubah otomatis menjadi "Lunas" jika total pembayaran sudah mencapai nominal utang.</li>
            <li><strong>Export Laporan</strong> Gunakan menu Laporan untuk mendownload data dalam format Excel atau mencetak PDF.</li>
        </ol>

        <hr>

        <h6><i class="bi bi-stack"></i> Teknologi yang Digunakan:</h6>
        <div class="row">
            <div class="col-md-6">
                <ul>
                    <li>PHP 8+ (Prosedural dengan PDO)</li>
                    <li>MySQL / MariaDB</li>
                    <li>Bootstrap 5.3</li>
                </ul>
            </div>
            <div class="col-md-6">
                <ul>
                    <li>Bootstrap Icons</li>
                    <li>CSS3 dengan efek Glassmorphism</li>
                    <li>JavaScript ES6+</li>
                </ul>
            </div>
        </div>

        <hr>

        <h6><i class="bi bi-person"></i> Tentang Pengembang</h6>
        <p>
            Aplikasi ini dikembangkan oleh <strong>Ayapremiumisme-tech</strong> untuk keperluan pribadi dalam mencatat dan mengelola
            data utang. Dibangun dengan <i class="bi bi-heart-fill" style="color: var(--accent-red);"></i> menggunakan
            teknologi web modern.
        </p>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
