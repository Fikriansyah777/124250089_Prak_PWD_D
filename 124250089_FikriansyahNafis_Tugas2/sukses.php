<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Pendaftaran Berhasil | ConsulWReja</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css">
</head>
<body class="d-flex align-items-center py-5" style="min-height: 100vh; background-color: #0f172a;">

<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-7">
            <div class="card course-card p-4 p-md-5 text-center border-info shadow-lg" style="background: rgba(255, 255, 255, 0.05); border-radius: 20px; backdrop-filter: blur(10px);">
                
                <div class="mb-4">
                    <div class="badge bg-success mb-3 px-4 py-2 fs-6">Pendaftaran Diterima</div>
                    <h1 class="fw-bold text-white">Selamat, <?php echo htmlspecialchars($_GET['nama']); ?>!</h1>
                    <p class="text-secondary">Anda telah terdaftar untuk layanan konsultasi Dr. Reja.</p>
                </div>

                <div class="bg-dark rounded-4 p-4 text-start mb-4 border border-secondary">
                    <h5 class="text-info mb-4 border-bottom border-secondary pb-2">Detail Pendaftaran:</h5>
                    
                    <div class="d-flex justify-content-between mb-2">
                        <span class="text-secondary">Kategori Layanan:</span>
                        <span class="text-white fw-bold"><?php echo htmlspecialchars($_GET['kategori']); ?></span>
                    </div>
                    
                    <div class="d-flex justify-content-between mb-2">
                        <span class="text-secondary">Jumlah Sesi:</span>
                        <span class="text-white"><?php echo htmlspecialchars($_GET['sesi']); ?> Sesi</span>
                    </div>

                    <hr class="border-secondary">

                    <div class="d-flex justify-content-between align-items-center">
                        <span class="text-secondary fs-5">Total Pembayaran:</span>
                        <span class="text-success fs-4 fw-800">Rp<?php echo number_format($_GET['total'], 0, ',', '.'); ?></span>
                    </div>
                </div>

                <div class="alert alert-info bg-info bg-opacity-10 border-info text-info small py-3">
                    <strong>Catatan:</strong> Nomor antrian resmi akan dikirimkan ke email Anda. Harap hadir 15 menit sebelum sesi dimulai.
                </div>

                <div class="mt-4">
                    <a href="index.html" class="btn btn-primary px-5 py-2 fw-bold" style="border-radius: 12px;">Kembali ke Beranda</a>
                </div>
                
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>