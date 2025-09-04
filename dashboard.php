<?php
require_once 'includes/auth.php';
require_once 'utils/registration_status.php';
$user_id = require_login('siswa');

// Ambil data terbaru user
$stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
$stmt->execute([$user_id]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);

// Hitung progres pengisian formulir
$total_fields = 0;
$filled_fields = 0;

$form_fields = [
    'jenis_kelamin', 'tempat_lahir', 'tanggal_lahir', 'agama', 'alamat', 'no_hp', 'asal_sekolah',
    'nama_ayah', 'pekerjaan_ayah', 'penghasilan_ayah', 'no_hp_ayah',
    'nama_ibu', 'pekerjaan_ibu', 'penghasilan_ibu', 'no_hp_ibu',
    'alamat_orang_tua', 'pilihan_jurusan'
];

foreach ($form_fields as $field) {
    $total_fields++;
    if (!empty($user[$field])) {
        $filled_fields++;
    }
}

// Cek dokumen yang sudah diupload
$document_types = ['ijazah', 'akta_kelahiran', 'foto_siswa', 'kartu_keluarga'];
$stmt_docs = $pdo->prepare("SELECT document_type FROM documents WHERE user_id = ?");
$stmt_docs->execute([$user_id]);
$uploaded_docs = $stmt_docs->fetchAll(PDO::FETCH_COLUMN);

foreach ($document_types as $doc_type) {
    $total_fields++;
    if (in_array($doc_type, $uploaded_docs)) {
        $filled_fields++;
    }
}

$completion_percentage = ($total_fields > 0) ? round(($filled_fields / $total_fields) * 100) : 0;

// Cek status pendaftaran
$registration_open = is_registration_open($pdo);
?>

<?php include 'includes/header.php'; ?>

<div class="card dashboard-card">
    <div class="dashboard-header">
        <h2>Selamat Datang, <?= htmlspecialchars($user['nama_lengkap']) ?>!</h2>
        <a href="logout.php" class="btn btn-danger btn-sm">Logout</a>
    </div>

    <div class="dashboard-section status-section">
        <h3>Status Pendaftaran Anda</h3>
        <div class="status-display status-<?= strtolower(htmlspecialchars($user['status_pendaftaran'])) ?>">
            <span class="status-text"><?= htmlspecialchars($user['status_pendaftaran']) ?></span>
        </div>
        <?php if ($user['status_pendaftaran'] == 'Menunggu'): ?>
            <p class="text-center" style="margin-top: 10px;">Pendaftaran Anda sedang dalam proses verifikasi. Silakan tunggu informasi selanjutnya.</p>
        <?php elseif ($user['status_pendaftaran'] == 'Diterima'): ?>
            <p class="text-center" style="margin-top: 10px; color: green;">Selamat! Pendaftaran Anda telah diterima.</p>
        <?php elseif ($user['status_pendaftaran'] == 'Ditolak'): ?>
            <p class="text-center" style="margin-top: 10px; color: red;">Mohon maaf, pendaftaran Anda ditolak. Silakan hubungi admin untuk informasi lebih lanjut.</p>
        <?php endif; ?>
    </div>

    <div class="dashboard-section info-section">
        <h3>Informasi Akun</h3>
        <div class="info-grid">
            <div><strong>No. Pendaftaran:</strong> <?= htmlspecialchars($user['nomor_pendaftaran']) ?></div>
            <div><strong>Email:</strong> <?= htmlspecialchars($user['email']) ?></div>
            <div><strong>NISN:</strong> <?= htmlspecialchars($user['nisn']) ?></div>
            <div><strong>Tahun Ajaran:</strong> <?= htmlspecialchars($user['tahun_ajaran']) ?></div>
        </div>
    </div>

    <div class="dashboard-section info-section">
        <h3>Data Pribadi</h3>
        <div class="info-grid">
            <div><strong>Nama Lengkap:</strong> <?= htmlspecialchars($user['nama_lengkap']) ?></div>
            <div><strong>Jenis Kelamin:</strong> <?= htmlspecialchars($user['jenis_kelamin'] ?? '-') ?></div>
            <div><strong>Tempat, Tgl Lahir:</strong> <?= htmlspecialchars(($user['tempat_lahir'] ?? '-') . ', ' . ($user['tanggal_lahir'] ?? '-')) ?></div>
            <div><strong>Agama:</strong> <?= htmlspecialchars($user['agama'] ?? '-') ?></div>
            <div><strong>Alamat:</strong> <?= htmlspecialchars($user['alamat'] ?? '-') ?></div>
            <div><strong>No. HP:</strong> <?= htmlspecialchars($user['no_hp'] ?? '-') ?></div>
            <div><strong>Asal Sekolah:</strong> <?= htmlspecialchars($user['asal_sekolah'] ?? '-') ?></div>
            <div><strong>Pilihan Jurusan:</strong> <?= htmlspecialchars($user['pilihan_jurusan'] ?? '-') ?></div>
        </div>
    </div>

    <div class="dashboard-section progress-section">
        <h3>Progress Formulir</h3>
        <div class="progress-bar-container">
            <div class="progress-bar" style="width: <?= $completion_percentage ?>%;"></div>
        </div>
        <p class="progress-text"><?= $completion_percentage ?>% Lengkap</p>
    </div>

    <div class="dashboard-section action-section">
        <h3>Aksi</h3>
        <?php if ($completion_percentage < 100): ?>
            <p>Lengkapi formulir pendaftaran Anda untuk melanjutkan proses.</p>
            <a href="formulir.php" class="btn">Lengkapi Formulir Pendaftaran</a>
        <?php else: ?>
            <p>Formulir Anda sudah lengkap. Anda dapat melihat atau mencetak bukti pendaftaran.</p>
            <a href="formulir.php" class="btn btn-secondary">Lihat/Edit Formulir</a>
            <a href="cetak_bukti.php" class="btn btn-success" target="_blank">Cetak Bukti Pendaftaran</a>
        <?php endif; ?>
        
        <?php if (!$registration_open): ?>
            <div class="alert alert-info" style="margin-top: 20px;">
                <p><?= get_registration_status_message($pdo) ?></p>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
