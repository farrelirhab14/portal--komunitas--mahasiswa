<?php
require_once __DIR__ . '/config/koneksi.php';
require_login();

$userId = (int) $_SESSION['user_id'];
$role   = $_SESSION['role'] ?? 'mahasiswa';
$nama   = $_SESSION['nama'] ?? 'Pengguna';

$stmt = mysqli_prepare($conn, 'SELECT k.id, k.nama_komunitas, k.kategori, a.jabatan, a.status FROM anggota_komunitas a JOIN komunitas k ON a.komunitas_id = k.id WHERE a.user_id = ? ORDER BY k.nama_komunitas ASC');
mysqli_stmt_bind_param($stmt, 'i', $userId);
mysqli_stmt_execute($stmt);
$myList = mysqli_fetch_all(mysqli_stmt_get_result($stmt), MYSQLI_ASSOC);
mysqli_stmt_close($stmt);
$pageTitle  = 'Komunitas Saya';
$activeMenu = 'komunitas_saya.php';
require __DIR__ . '/includes/layout_start.php';
?>

    <div class="d-flex justify-content-between align-items-center mb-3">
        <span class="text-muted small">Daftar keanggotaan komunitas yang pernah Anda ajukan.</span>
        <a href="komunitas.php" class="btn btn-primary btn-sm">
            <i class="bi bi-search me-1"></i> Cari Komunitas
        </a>
    </div>

    <?php if (empty($myList)): ?>
        <div class="alert alert-info d-flex align-items-center gap-2">
            <i class="bi bi-info-circle-fill"></i>
            <span>Anda belum bergabung dengan komunitas manapun. <a href="komunitas.php" class="alert-link">Jelajahi direktori komunitas</a>.</span>
        </div>
    <?php else: ?>
        <div class="card shadow-sm">
            <div class="card-header">
                <i class="bi bi-bookmark-check text-primary me-2"></i>Status Keanggotaan Saya
            </div>
            <div class="table-responsive">
                <table class="table table-hover mb-0 align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>Nama Komunitas</th>
                            <th>Kategori</th>
                            <th>Jabatan</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($myList as $item): ?>
                            <?php
                            $badgeClass = match ($item['status']) {
                                'approved' => 'bg-success',
                                'rejected' => 'bg-danger',
                                default    => 'bg-warning text-dark',
                            };
                            ?>
                            <tr>
                                <td class="fw-semibold"><?= e($item['nama_komunitas']) ?></td>
                                <td><span class="badge bg-primary-subtle text-primary border border-primary-subtle"><?= e($item['kategori']) ?></span></td>
                                <td><?= e($item['jabatan']) ?></td>
                                <td><span class="badge <?= $badgeClass ?>"><?= e(ucfirst($item['status'])) ?></span></td>
                                <td>
                                    <a href="detail_komunitas.php?id=<?= (int) $item['id'] ?>" class="btn btn-sm btn-outline-primary">
                                        <i class="bi bi-eye me-1"></i> Detail
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    <?php endif; ?>

<?php require __DIR__ . '/includes/layout_end.php'; ?>
