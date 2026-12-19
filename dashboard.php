<?php
require_once __DIR__ . '/config/koneksi.php';
require_login();

$userId = (int) $_SESSION['user_id'];
$nama   = $_SESSION['nama'] ?? 'Pengguna';
$role   = $_SESSION['role'] ?? 'mahasiswa';

// Statistik ringkas SIAKAD
$totalKomunitas  = (int) (mysqli_fetch_row(mysqli_query($conn, 'SELECT COUNT(*) FROM komunitas'))[0] ?? 0);
$totalKegiatan   = (int) (mysqli_fetch_row(mysqli_query($conn, 'SELECT COUNT(*) FROM kegiatan'))[0] ?? 0);
$totalPengumuman = (int) (mysqli_fetch_row(mysqli_query($conn, 'SELECT COUNT(*) FROM pengumuman'))[0] ?? 0);

if ($role === 'mahasiswa') {
    $stmtStat = mysqli_prepare($conn, 'SELECT COUNT(*) FROM anggota_komunitas WHERE user_id = ? AND status = "approved"');
    mysqli_stmt_bind_param($stmtStat, 'i', $userId);
    mysqli_stmt_execute($stmtStat);
    $stat4Value = (int) (mysqli_fetch_row(mysqli_stmt_get_result($stmtStat))[0] ?? 0);
    mysqli_stmt_close($stmtStat);
    $stat4Label = 'Komunitas Diikuti';
    $stat4Icon  = 'bi-bookmark-check-fill';
} else {
    $stat4Value = (int) (mysqli_fetch_row(mysqli_query($conn, 'SELECT COUNT(*) FROM anggota_komunitas WHERE status = "pending"'))[0] ?? 0);
    $stat4Label = 'Pendaftar Pending';
    $stat4Icon  = 'bi-hourglass-split';
}

// Agenda kegiatan terbaru
$resKeg = mysqli_query($conn, 'SELECT kg.judul, kg.tanggal, k.id AS komunitas_id, k.nama_komunitas FROM kegiatan kg JOIN komunitas k ON kg.komunitas_id = k.id ORDER BY kg.tanggal DESC LIMIT 4');
$recentKegiatan = $resKeg ? mysqli_fetch_all($resKeg, MYSQLI_ASSOC) : [];

// Pengumuman terbaru
$resPeng = mysqli_query($conn, 'SELECT p.judul, p.tanggal_posting, k.id AS komunitas_id, k.nama_komunitas FROM pengumuman p JOIN komunitas k ON p.komunitas_id = k.id ORDER BY p.tanggal_posting DESC LIMIT 4');
$recentPengumuman = $resPeng ? mysqli_fetch_all($resPeng, MYSQLI_ASSOC) : [];

$menusByRole = [
    'mahasiswa' => [
        ['label' => 'Direktori Komunitas', 'desc' => 'Jelajahi dan cari komunitas (ORMAWA, UKM, Networking).', 'href' => 'komunitas.php', 'icon' => 'bi-people-fill'],
        ['label' => 'Komunitas Saya', 'desc' => 'Lihat status keanggotaan komunitas yang diikuti.', 'href' => 'komunitas_saya.php', 'icon' => 'bi-bookmark-check-fill'],
        ['label' => 'Kegiatan & Pengumuman', 'desc' => 'Lihat jadwal kegiatan dan pengumuman terbaru.', 'href' => 'kegiatan_pengumuman.php', 'icon' => 'bi-calendar-event-fill'],
        ['label' => 'Profil Saya', 'desc' => 'Lihat dan perbarui data profil pribadi.', 'href' => 'profil.php', 'icon' => 'bi-person-circle'],
    ],
    'pengurus' => [
        ['label' => 'Kelola Anggota Komunitas', 'desc' => 'Terima atau tolak pendaftar serta atur jabatan anggota.', 'href' => 'kelola_komunitas.php', 'icon' => 'bi-building-gear'],
        ['label' => 'Kelola Kegiatan (CRUD)', 'desc' => 'Tambah, ubah, dan hapus agenda kegiatan komunitas.', 'href' => 'kelola_kegiatan.php', 'icon' => 'bi-calendar-plus-fill'],
        ['label' => 'Kelola Pengumuman (CRUD)', 'desc' => 'Buat dan kelola pengumuman untuk anggota.', 'href' => 'kelola_kegiatan.php', 'icon' => 'bi-megaphone-fill'],
        ['label' => 'Profil Saya', 'desc' => 'Lihat dan perbarui data profil pribadi.', 'href' => 'profil.php', 'icon' => 'bi-person-circle'],
    ],
    'admin' => [
        ['label' => 'Direktori Komunitas', 'desc' => 'Lihat seluruh komunitas beserta kegiatan dan pengumuman.', 'href' => 'komunitas.php', 'icon' => 'bi-people-fill'],
        ['label' => 'Manajemen Komunitas', 'desc' => 'Kelola daftar komunitas (ORMAWA, UKM, Networking).', 'href' => 'kelola_komunitas.php', 'icon' => 'bi-building-gear'],
        ['label' => 'Kelola Kegiatan & Pengumuman', 'desc' => 'Pantau dan kelola seluruh kegiatan serta pengumuman.', 'href' => 'kelola_kegiatan.php', 'icon' => 'bi-megaphone-fill'],
        ['label' => 'Profil Saya', 'desc' => 'Lihat dan perbarui data profil pribadi.', 'href' => 'profil.php', 'icon' => 'bi-person-circle'],
    ],
];

$menus = $menusByRole[$role] ?? $menusByRole['mahasiswa'];

$pageTitle  = 'Dashboard';
$activeMenu = 'dashboard.php';
require __DIR__ . '/includes/layout_start.php';
?>

<div class="card shadow-sm mb-4 bg-primary text-white border-0">
    <div class="card-body p-4 d-flex flex-wrap justify-content-between align-items-center gap-3">
        <div>
            <h4 class="fw-bold mb-1">Selamat datang, <?= e($nama) ?>!</h4>
            <p class="mb-0 opacity-75">Anda login sebagai <strong><?= e(ucfirst($role)) ?></strong> pada Portal Komunitas Mahasiswa Universitas Esa Unggul.</p>
        </div>
        <a href="komunitas.php" class="btn btn-light text-primary fw-semibold btn-sm">
            <i class="bi bi-search me-1"></i> Jelajahi Komunitas
        </a>
    </div>
</div>

<!-- Ringkasan Statistik -->
<div class="row g-3 mb-4">
    <div class="col-sm-6 col-xl-3">
        <div class="card shadow-sm siakad-stat-card h-100">
            <div class="card-body d-flex align-items-center gap-3">
                <div class="siakad-stat-icon bg-primary-subtle text-primary">
                    <i class="bi bi-people-fill"></i>
                </div>
                <div>
                    <div class="text-muted small">Total Komunitas</div>
                    <div class="fs-4 fw-bold"><?= $totalKomunitas ?></div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="card shadow-sm siakad-stat-card h-100">
            <div class="card-body d-flex align-items-center gap-3">
                <div class="siakad-stat-icon bg-primary-subtle text-primary">
                    <i class="bi <?= e($stat4Icon) ?>"></i>
                </div>
                <div>
                    <div class="text-muted small"><?= e($stat4Label) ?></div>
                    <div class="fs-4 fw-bold"><?= $stat4Value ?></div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="card shadow-sm siakad-stat-card h-100">
            <div class="card-body d-flex align-items-center gap-3">
                <div class="siakad-stat-icon bg-primary-subtle text-primary">
                    <i class="bi bi-calendar-event-fill"></i>
                </div>
                <div>
                    <div class="text-muted small">Total Kegiatan</div>
                    <div class="fs-4 fw-bold"><?= $totalKegiatan ?></div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="card shadow-sm siakad-stat-card h-100">
            <div class="card-body d-flex align-items-center gap-3">
                <div class="siakad-stat-icon bg-primary-subtle text-primary">
                    <i class="bi bi-megaphone-fill"></i>
                </div>
                <div>
                    <div class="text-muted small">Total Pengumuman</div>
                    <div class="fs-4 fw-bold"><?= $totalPengumuman ?></div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Akses Cepat -->
<h6 class="text-muted text-uppercase fw-bold small mb-3">Akses Cepat</h6>
<div class="row g-3 mb-4">
    <?php foreach ($menus as $menu): ?>
        <div class="col-md-6 col-xl-3">
            <div class="card h-100 shadow-sm siakad-stat-card">
                <div class="card-body d-flex flex-column">
                    <div class="d-flex align-items-center gap-2 mb-2">
                        <span class="badge bg-primary-subtle text-primary p-2 rounded-2">
                            <i class="bi <?= e($menu['icon']) ?> fs-6"></i>
                        </span>
                        <h6 class="card-title mb-0 fw-bold"><?= e($menu['label']) ?></h6>
                    </div>
                    <p class="card-text text-muted small flex-grow-1"><?= e($menu['desc']) ?></p>
                    <a href="<?= e($menu['href']) ?>" class="btn btn-sm btn-outline-primary align-self-start">
                        Buka <i class="bi bi-arrow-right ms-1"></i>
                    </a>
                </div>
            </div>
        </div>
    <?php endforeach; ?>
</div>

<!-- Panel Informasi SIAKAD -->
<div class="row g-4">
    <div class="col-lg-6">
        <div class="card shadow-sm h-100">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span><i class="bi bi-calendar2-week text-primary me-2"></i>Jadwal Kegiatan Terbaru</span>
                <a href="kegiatan_pengumuman.php" class="btn btn-sm btn-link text-decoration-none p-0">Lihat Semua</a>
            </div>
            <div class="card-body p-0">
                <?php if (empty($recentKegiatan)): ?>
                    <div class="p-3 text-muted small">Belum ada agenda kegiatan.</div>
                <?php else: ?>
                    <div class="table-responsive">
                        <table class="table table-hover mb-0 align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th>Kegiatan</th>
                                    <th>Komunitas</th>
                                    <th>Tanggal</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($recentKegiatan as $keg): ?>
                                    <tr>
                                        <td class="fw-medium small"><?= e($keg['judul']) ?></td>
                                        <td class="small">
                                            <a href="detail_komunitas.php?id=<?= (int) $keg['komunitas_id'] ?>" class="text-decoration-none">
                                                <?= e($keg['nama_komunitas']) ?>
                                            </a>
                                        </td>
                                        <td class="small text-muted text-nowrap"><?= e($keg['tanggal']) ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <div class="col-lg-6">
        <div class="card shadow-sm h-100">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span><i class="bi bi-megaphone text-primary me-2"></i>Pengumuman Terbaru</span>
                <a href="kegiatan_pengumuman.php" class="btn btn-sm btn-link text-decoration-none p-0">Lihat Semua</a>
            </div>
            <div class="card-body p-0">
                <?php if (empty($recentPengumuman)): ?>
                    <div class="p-3 text-muted small">Belum ada pengumuman.</div>
                <?php else: ?>
                    <div class="list-group list-group-flush">
                        <?php foreach ($recentPengumuman as $peng): ?>
                            <a href="detail_komunitas.php?id=<?= (int) $peng['komunitas_id'] ?>" class="list-group-item list-group-item-action py-3">
                                <div class="d-flex justify-content-between align-items-start gap-2">
                                    <div class="fw-semibold small"><?= e($peng['judul']) ?></div>
                                    <small class="text-muted text-nowrap"><?= e(substr($peng['tanggal_posting'], 0, 10)) ?></small>
                                </div>
                                <small class="text-primary"><?= e($peng['nama_komunitas']) ?></small>
                            </a>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<?php require __DIR__ . '/includes/layout_end.php'; ?>
