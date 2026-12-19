<?php
require_once __DIR__ . '/config/koneksi.php';
require_login();

$q        = trim($_GET['q'] ?? '');
$kategori = trim($_GET['kategori'] ?? 'Semua');
$allowedKategori = ['Semua', 'ORMAWA', 'UKM', 'Networking'];
if (!in_array($kategori, $allowedKategori, true)) {
    $kategori = 'Semua';
}

$sql = 'SELECT id, nama_komunitas, kategori, deskripsi FROM komunitas WHERE 1=1';
$params = [];
$types  = '';

if ($q !== '') {
    $sql .= ' AND nama_komunitas LIKE ?';
    $params[] = '%' . $q . '%';
    $types .= 's';
}
if ($kategori !== 'Semua') {
    $sql .= ' AND kategori = ?';
    $params[] = $kategori;
    $types .= 's';
}
$sql .= ' ORDER BY nama_komunitas ASC';

$stmt = mysqli_prepare($conn, $sql);
if ($types !== '') {
    mysqli_stmt_bind_param($stmt, $types, ...$params);
}
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$komunitasList = mysqli_fetch_all($result, MYSQLI_ASSOC);
mysqli_stmt_close($stmt);

$pageTitle  = 'Direktori Komunitas';
$activeMenu = 'komunitas.php';
require __DIR__ . '/includes/layout_start.php';
?>

    <div class="card shadow-sm mb-4">
        <div class="card-body">
            <form method="GET" action="" class="row g-2 align-items-center">
                <div class="col-md-6">
                    <div class="input-group">
                        <span class="input-group-text bg-light"><i class="bi bi-search text-muted"></i></span>
                        <input type="text" name="q" class="form-control" placeholder="Cari nama komunitas..." value="<?= e($q) ?>">
                    </div>
                </div>
                <div class="col-md-4">
                    <select name="kategori" class="form-select">
                        <?php foreach ($allowedKategori as $kat): ?>
                            <option value="<?= e($kat) ?>" <?= $kategori === $kat ? 'selected' : '' ?>>Kategori: <?= e($kat) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-2 d-grid">
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-funnel me-1"></i> Cari
                    </button>
                </div>
            </form>
        </div>
    </div>

    <?php if (empty($komunitasList)): ?>
        <div class="alert alert-info d-flex align-items-center gap-2">
            <i class="bi bi-info-circle-fill"></i>
            <span>Tidak ada komunitas yang ditemukan.</span>
        </div>
    <?php else: ?>
        <div class="row g-3">
            <?php foreach ($komunitasList as $item): ?>
                <div class="col-md-6 col-xl-4">
                    <div class="card h-100 shadow-sm siakad-stat-card">
                        <div class="card-body d-flex flex-column">
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <span class="badge bg-primary-subtle text-primary border border-primary-subtle"><?= e($item['kategori']) ?></span>
                                <i class="bi bi-building text-muted"></i>
                            </div>
                            <h5 class="card-title fw-bold"><?= e($item['nama_komunitas']) ?></h5>
                            <p class="card-text text-muted small flex-grow-1">
                                <?= e(mb_strimwidth($item['deskripsi'], 0, 120, '...')) ?>
                            </p>
                            <a href="detail_komunitas.php?id=<?= (int) $item['id'] ?>" class="btn btn-outline-primary btn-sm mt-2">
                                Lihat Detail <i class="bi bi-arrow-right ms-1"></i>
                            </a>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

<?php require __DIR__ . '/includes/layout_end.php'; ?>
