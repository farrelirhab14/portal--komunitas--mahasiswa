<?php
require_once __DIR__ . '/config/koneksi.php';

if (is_logged_in()) {
    header('Location: dashboard.php');
    exit;
}

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama     = trim($_POST['nama'] ?? '');
    $nim      = trim($_POST['nim'] ?? '');
    $email    = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm  = $_POST['confirm_password'] ?? '';

    if ($nama === '' || $nim === '' || $email === '' || $password === '') {
        $error = 'Semua field wajib diisi.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Format email tidak valid.';
    } elseif (strlen($password) < 6) {
        $error = 'Password minimal 6 karakter.';
    } elseif ($password !== $confirm) {
        $error = 'Konfirmasi password tidak cocok.';
    } else {
        $stmt = mysqli_prepare($conn, 'SELECT id FROM users WHERE email = ? OR nim = ? LIMIT 1');
        mysqli_stmt_bind_param($stmt, 'ss', $email, $nim);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_store_result($stmt);

        if (mysqli_stmt_num_rows($stmt) > 0) {
            $error = 'Email atau NIM sudah terdaftar.';
        } else {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $role = 'mahasiswa';
            $insert = mysqli_prepare($conn, 'INSERT INTO users (nama, nim, email, password, role) VALUES (?, ?, ?, ?, ?)');
            mysqli_stmt_bind_param($insert, 'sssss', $nama, $nim, $email, $hash, $role);

            if (mysqli_stmt_execute($insert)) {
                $success = 'Registrasi berhasil! Silakan login.';
            } else {
                $error = 'Terjadi kesalahan saat menyimpan data.';
            }
            mysqli_stmt_close($insert);
        }
        mysqli_stmt_close($stmt);
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar - Portal Komunitas Mahasiswa — Universitas Esa Unggul</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="assets/css/style.css" rel="stylesheet">
</head>
<body>
<div class="container-fluid p-0">
    <div class="row g-0 siakad-auth-wrapper">
        <div class="col-lg-5 d-none d-lg-flex siakad-auth-banner">
            <div>
                <div class="d-flex align-items-center gap-3 mb-4">
                    <div class="siakad-brand-icon" style="width:48px;height:48px;font-size:1.5rem;">
                        <i class="bi bi-mortarboard-fill"></i>
                    </div>
                    <div>
                        <h5 class="mb-0 fw-bold">Universitas Esa Unggul</h5>
                        <small class="opacity-75">Sistem Informasi Kemahasiswaan</small>
                    </div>
                </div>
                <h2 class="fw-bold mb-3">Registrasi Akun Mahasiswa</h2>
                <p class="opacity-90 mb-4">
                    Buat akun mahasiswa untuk menjelajahi berbagai organisasi, unit kegiatan mahasiswa, dan komunitas pengembangan diri di lingkungan Universitas Esa Unggul.
                </p>
            </div>
            <div class="small opacity-75">
                &copy; <?= date('Y') ?> Portal Komunitas Mahasiswa — Universitas Esa Unggul
            </div>
        </div>

        <div class="col-lg-7 siakad-auth-form-panel">
            <div class="w-100" style="max-width: 480px;">
                <div class="card shadow-sm">
                    <div class="card-body p-4 p-sm-5">
                        <h4 class="fw-bold mb-1">Daftar Akun Baru</h4>
                        <p class="text-muted small mb-4">Lengkapi data mahasiswa di bawah ini.</p>

                        <?php if ($error !== ''): ?>
                            <div class="alert alert-danger d-flex align-items-center gap-2 py-2 small">
                                <i class="bi bi-exclamation-triangle-fill"></i>
                                <span><?= e($error) ?></span>
                            </div>
                        <?php endif; ?>
                        <?php if ($success !== ''): ?>
                            <div class="alert alert-success d-flex align-items-center gap-2 py-2 small">
                                <i class="bi bi-check-circle-fill"></i>
                                <span><?= e($success) ?></span>
                            </div>
                        <?php endif; ?>

                        <form method="POST" action="">
                            <div class="mb-3">
                                <label class="form-label small fw-semibold">Nama Lengkap</label>
                                <input type="text" name="nama" class="form-control" placeholder="Contoh: Budi Santoso" value="<?= e($_POST['nama'] ?? '') ?>" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label small fw-semibold">NIM</label>
                                <input type="text" name="nim" class="form-control" placeholder="Contoh: 20240801001" value="<?= e($_POST['nim'] ?? '') ?>" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label small fw-semibold">Email</label>
                                <input type="email" name="email" class="form-control" placeholder="nama@kampus.ac.id" value="<?= e($_POST['email'] ?? '') ?>" required>
                            </div>
                            <div class="row g-2 mb-4">
                                <div class="col-sm-6">
                                    <label class="form-label small fw-semibold">Password</label>
                                    <input type="password" name="password" class="form-control" placeholder="Min. 6 karakter" required>
                                </div>
                                <div class="col-sm-6">
                                    <label class="form-label small fw-semibold">Konfirmasi Password</label>
                                    <input type="password" name="confirm_password" class="form-control" placeholder="Ulangi password" required>
                                </div>
                            </div>
                            <button type="submit" class="btn btn-primary w-100 py-2 fw-semibold">
                                <i class="bi bi-person-plus-fill me-1"></i> Daftar Sekarang
                            </button>
                        </form>

                        <hr class="my-4">
                        <p class="text-center small text-muted mb-0">
                            Sudah punya akun? <a href="login.php" class="fw-semibold text-decoration-none">Login di sini</a>
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
</body>
</html>
