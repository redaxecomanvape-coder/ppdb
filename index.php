<?php 
include 'includes/header.php'; 
require_once 'utils/registration_status.php';

$tahun_ajaran = get_setting($pdo, 'tahun_ajaran_aktif');
$tgl_buka = new DateTime(get_setting($pdo, 'tgl_buka'));
$tgl_tutup = new DateTime(get_setting($pdo, 'tgl_tutup'));
$tgl_pengumuman = new DateTime(get_setting($pdo, 'pengumuman'));
?>

<div class="card text-center">
    <h1>Selamat Datang di PPDB Online</h1>
    <p style="font-size: 1.2rem;">Penerimaan Peserta Didik Baru Tahun Ajaran <strong><?= htmlspecialchars($tahun_ajaran) ?></strong></p>
    
    <div style="max-width: 800px; margin: 2rem auto; text-align: left;">
        <h3>Jadwal PPDB:</h3>
        <ul>
            <li><strong>Pendaftaran:</strong> <?= $tgl_buka->format('d M Y H:i') ?> - <?= $tgl_tutup->format('d M Y H:i') ?></li>
            <li><strong>Pengumuman:</strong> <?= $tgl_pengumuman->format('d M Y H:i') ?></li>
        </ul>
    </div>
    
    <hr style="margin: 2rem 0;">
    
    <?php 
    $sekarang = new DateTime();
    if ($sekarang >= $tgl_buka && $sekarang <= $tgl_tutup): ?>
        <p>Pendaftaran saat ini sedang dibuka. Silakan menuju halaman pendaftaran atau login jika sudah memiliki akun.</p>
        <div style="max-width: 300px; margin: 1rem auto;">
            <a href="register.php" class="btn">Daftar Sekarang</a>
        </div>
    <?php else: ?>
        <p>Pendaftaran saat ini sedang ditutup.</p>
        <p>Jadwal Pendaftaran: <strong><?= $tgl_buka->format('d M Y H:i') ?></strong> sampai <strong><?= $tgl_tutup->format('d M Y H:i') ?></strong></p>
    <?php endif; ?>
    
    <div style="margin-top: 2rem;">
        <p>Sudah memiliki akun?</p>
        <div style="max-width: 300px; margin: 1rem auto;">
            <a href="login.php" class="btn btn-secondary">Login</a>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>