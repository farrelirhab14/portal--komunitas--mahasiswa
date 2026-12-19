<?php
$pageTitle  = $pageTitle ?? 'Dashboard';
$activeMenu = $activeMenu ?? basename($_SERVER['PHP_SELF']);
$userNama   = $_SESSION['nama'] ?? 'Pengguna';
$userRole   = $_SESSION['role'] ?? 'mahasiswa';
$userNim    = $_SESSION['nim'] ?? '';

$initials = '';
foreach (preg_split('/\s+/', trim($userNama)) as $part) {
    if ($part !== '') {
        $initials .= mb_strtoupper(mb_substr($part, 0, 1));
    }
    if (mb_strlen($initials) >= 2) {
        break;
    }
}
if ($initials === '') {
    $initials = 'U';
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($pageTitle) ?> - Portal Komunitas Mahasiswa — Universitas Esa Unggul</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="assets/css/style.css" rel="stylesheet">
</head>
<body>
<div class="siakad-backdrop" id="siakadBackdrop"></div>

<div class="siakad-wrapper">
    <!-- Sidebar SIAKAD -->
    <aside class="siakad-sidebar" id="siakadSidebar">
        <a href="dashboard.php" class="siakad-brand">
            <div class="siakad-brand-icon">
                <i class="bi bi-mortarboard-fill"></i>
            </div>
            <div class="siakad-brand-text">
                <span class="siakad-brand-title">Portal Komunitas</span>
                <span class="siakad-brand-sub">Universitas Esa Unggul</span>
            </div>
        </a>

        <nav class="siakad-nav">
            <div class="siakad-nav-label">Menu Utama</div>
            <a href="dashboard.php" class="siakad-nav-link <?= $activeMenu === 'dashboard.php' ? 'active' : '' ?>">
                <i class="bi bi-grid-1x2-fill"></i>
                <span>Dashboard</span>
            </a>
            <a href="komunitas.php" class="siakad-nav-link <?= ($activeMenu === 'komunitas.php' || $activeMenu === 'detail_komunitas.php') ? 'active' : '' ?>">
                <i class="bi bi-people-fill"></i>
                <span>Direktori Komunitas</span>
            </a>
            <?php if ($userRole === 'mahasiswa'): ?>
                <a href="komunitas_saya.php" class="siakad-nav-link <?= $activeMenu === 'komunitas_saya.php' ? 'active' : '' ?>">
                    <i class="bi bi-bookmark-check-fill"></i>
                    <span>Komunitas Saya</span>
                </a>
            <?php endif; ?>
            <a href="kegiatan_pengumuman.php" class="siakad-nav-link <?= $activeMenu === 'kegiatan_pengumuman.php' ? 'active' : '' ?>">
                <i class="bi bi-calendar-event-fill"></i>
                <span>Kegiatan &amp; Pengumuman</span>
            </a>

            <?php if ($userRole === 'pengurus' || $userRole === 'admin'): ?>
                <div class="siakad-nav-label">Pengelolaan</div>
                <a href="kelola_komunitas.php" class="siakad-nav-link <?= $activeMenu === 'kelola_komunitas.php' ? 'active' : '' ?>">
                    <i class="bi bi-building-gear"></i>
                    <span><?= $userRole === 'admin' ? 'Manajemen Komunitas' : 'Kelola Anggota' ?></span>
                </a>
                <a href="kelola_kegiatan.php" class="siakad-nav-link <?= $activeMenu === 'kelola_kegiatan.php' ? 'active' : '' ?>">
                    <i class="bi bi-megaphone-fill"></i>
                    <span>Kelola Kegiatan &amp; Info</span>
                </a>
            <?php endif; ?>

            <div class="siakad-nav-label">Akun</div>
            <a href="profil.php" class="siakad-nav-link <?= $activeMenu === 'profil.php' ? 'active' : '' ?>">
                <i class="bi bi-person-circle"></i>
                <span>Profil Saya</span>
            </a>
            <a href="logout.php" class="siakad-nav-link">
                <i class="bi bi-box-arrow-right"></i>
                <span>Logout</span>
            </a>
        </nav>

        <div class="siakad-sidebar-footer">
            <div class="d-flex align-items-center gap-2">
                <div class="siakad-avatar bg-white text-primary">
                    <?= e($initials) ?>
                </div>
                <div class="overflow-hidden">
                    <div class="fw-semibold small text-truncate"><?= e($userNama) ?></div>
                    <div class="small opacity-75 text-truncate">
                        <?= e(ucfirst($userRole)) ?><?= $userNim !== '' ? ' · ' . e($userNim) : '' ?>
                    </div>
                </div>
            </div>
        </div>
    </aside>

    <!-- Main Content Area -->
    <div class="siakad-main">
        <header class="siakad-topbar">
            <div class="d-flex align-items-center gap-3">
                <button type="button" class="btn btn-outline-primary btn-sm d-lg-none" id="siakadSidebarToggle" aria-label="Toggle menu">
                    <i class="bi bi-list fs-5"></i>
                </button>
                <div>
                    <h5 class="mb-0 fw-bold"><?= e($pageTitle) ?></h5>
                    <nav aria-label="breadcrumb" class="d-none d-sm-block">
                        <ol class="breadcrumb mb-0 small">
                            <li class="breadcrumb-item"><a href="dashboard.php" class="text-decoration-none">Beranda</a></li>
                            <?php if ($activeMenu !== 'dashboard.php'): ?>
                                <li class="breadcrumb-item active" aria-current="page"><?= e($pageTitle) ?></li>
                            <?php endif; ?>
                        </ol>
                    </nav>
                </div>
            </div>

            <div class="d-flex align-items-center gap-2">
                <span class="badge bg-primary-subtle text-primary border border-primary-subtle px-2 py-1 d-none d-md-inline-flex align-items-center gap-1">
                    <i class="bi bi-shield-check"></i> <?= e(ucfirst($userRole)) ?>
                </span>
                <a href="profil.php" class="btn btn-light btn-sm border d-flex align-items-center gap-2">
                    <span class="siakad-avatar" style="width:24px;height:24px;font-size:0.7rem;"><?= e($initials) ?></span>
                    <span class="d-none d-sm-inline"><?= e($userNama) ?></span>
                </a>
                <a href="logout.php" class="btn btn-outline-danger btn-sm" title="Logout">
                    <i class="bi bi-box-arrow-right"></i>
                    <span class="d-none d-md-inline ms-1">Logout</span>
                </a>
            </div>
        </header>

        <main class="siakad-content">
