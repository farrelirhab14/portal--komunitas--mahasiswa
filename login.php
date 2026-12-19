<?php
require_once __DIR__ . '/config/koneksi.php';

if (is_logged_in()) {
    header('Location: dashboard.php');
    exit;
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email    = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($email === '' || $password === '') {
        $error = 'Email dan password wajib diisi.';
    } else {
        $stmt = mysqli_prepare($conn, 'SELECT id, nama, nim, email, password, role FROM users WHERE email = ? LIMIT 1');
        mysqli_stmt_bind_param($stmt, 's', $email);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);
        $user = mysqli_fetch_assoc($result);
        mysqli_stmt_close($stmt);

        if ($user && password_verify($password, $user['password'])) {
            session_regenerate_id(true);
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['nama']    = $user['nama'];
            $_SESSION['nim']     = $user['nim'];
            $_SESSION['email']   = $user['email'];
            $_SESSION['role']    = $user['role'];

            header('Location: dashboard.php');
            exit;
        } else {
            $error = 'Email atau password salah.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Portal Komunitas Mahasiswa — Universitas Esa Unggul</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="assets/css/style.css" rel="stylesheet">
</head>
<body>
<div class="container-fluid p-0">
    <div class="row g-0 siakad-auth-wrapper">
        <div class="col-lg-6 d-none d-lg-flex siakad-auth-banner">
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
                <h2 class="fw-bold mb-3">Portal Komunitas Mahasiswa</h2>
                <p class="opacity-90 mb-4" style="max-width: 440px;">
                    Akses direktori ORMAWA, UKM, dan komunitas networking kampus, pantau jadwal kegiatan terbaru, serta kelola keanggotaan Anda dalam satu portal terpadu.
                </p>
                <div class="d-flex flex-column gap-2 small opacity-90">
                    <div><i class="bi bi-check-circle-fill me-2"></i>Pendaftaran &amp; status keanggotaan terintegrasi</div>
                    <div><i class="bi bi-check-circle-fill me-2"></i>Jadwal kegiatan &amp; pengumuman resmi komunitas</div>
                    <div><i class="bi bi-check-circle-fill me-2"></i>Panel pengelolaan khusus Pengurus &amp; Admin</div>
                </div>
            </div>
            <div class="small opacity-75">
                &copy; <?= date('Y') ?> Portal Komunitas Mahasiswa — Universitas Esa Unggul
            </div>
        </div>

        <div class="col-lg-6 siakad-auth-form-panel">
            <div class="w-100" style="max-width: 420px;">
                <div class="text-center d-lg-none mb-4">
                    <div class="d-inline-flex align-items-center justify-content-center bg-primary text-white rounded-3 mb-2" style="width:48px;height:48px;font-size:1.4rem;">
                        <i class="bi bi-mortarboard-fill"></i>
                    </div>
                    <h5 class="fw-bold mb-0">Portal Komunitas Mahasiswa</h5>
                    <small class="text-muted">Universitas Esa Unggul</small>
                </div>

                <div class="card shadow-sm">
                    <div class="card-body p-4 p-sm-5">
                        <h4 class="fw-bold mb-1">Masuk ke Portal</h4>
                        <p class="text-muted small mb-4">Silakan login menggunakan akun kampus Anda.</p>

                        <?php if ($error !== ''): ?>
                            <div class="alert alert-danger d-flex align-items-center gap-2 py-2 small">
                                <i class="bi bi-exclamation-triangle-fill"></i>
                                <span><?= e($error) ?></span>
                            </div>
                        <?php endif; ?>

                        <form method="POST" action="">
                            <div class="mb-3">
                                <label class="form-label small fw-semibold">Email</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light"><i class="bi bi-envelope text-muted"></i></span>
                                    <input type="email" name="email" class="form-control" placeholder="nama@kampus.ac.id" value="<?= e($_POST['email'] ?? '') ?>" required>
                                </div>
                            </div>
                            <div class="mb-4">
                                <label class="form-label small fw-semibold">Password</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light"><i class="bi bi-lock text-muted"></i></span>
                                    <input type="password" name="password" class="form-control" placeholder="Masukkan password" required>
                                </div>
                            </div>
                            <button type="submit" class="btn btn-primary w-100 py-2 fw-semibold">
                                <i class="bi bi-box-arrow-in-right me-1"></i> Masuk
                            </button>
                        </form>

                        <hr class="my-4">
                        <p class="text-center small text-muted mb-0">
                            Belum punya akun mahasiswa? <a href="register.php" class="fw-semibold text-decoration-none">Daftar di sini</a>
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
</body>
</html>
