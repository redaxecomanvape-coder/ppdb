<?php
require_once 'config/database.php';
require_once 'utils/registration_status.php';
require_once 'utils/email_notification.php';

$errors = [];
$success_message = '';

// Cek apakah pendaftaran sedang dibuka
$registration_open = is_registration_open($pdo);

if (!$registration_open) {
    $errors[] = 'Pendaftaran saat ini sedang ditutup. ' . get_registration_status_message($pdo);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && $registration_open) {
    $nama_lengkap = trim($_POST['nama_lengkap']);
    $email = trim($_POST['email']);
    $nisn = trim($_POST['nisn']);
    $password = $_POST['password'];
    $password_confirm = $_POST['password_confirm'];

    // Validasi
    if (empty($nama_lengkap)) $errors[] = 'Nama lengkap wajib diisi.';
    if (empty($email)) $errors[] = 'Email wajib diisi.';
    elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Format email tidak valid.';
    if (empty($nisn)) $errors[] = 'NISN wajib diisi.';
    elseif (!is_numeric($nisn)) $errors[] = 'NISN harus berupa angka.';
    if (empty($password)) $errors[] = 'Password wajib diisi.';
    if ($password !== $password_confirm) $errors[] = 'Konfirmasi password tidak cocok.';

    // Cek jika email atau NISN sudah ada
    if (empty($errors)) {
        $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ? OR nisn = ?");
        $stmt->execute([$email, $nisn]);
        if ($stmt->fetch()) {
            $errors[] = 'Email atau NISN sudah terdaftar.';
        }
    }

    // Jika tidak ada error, simpan ke database
    if (empty($errors)) {
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);
        $nomor_pendaftaran = 'PPDB' . date('Y') . rand(1000, 9999);

        try {
            $stmt = $pdo->prepare(
                "INSERT INTO users (nama_lengkap, email, nisn, password, nomor_pendaftaran, role, tahun_ajaran) 
                 VALUES (?, ?, ?, ?, ?, 'siswa', ?)"
            );
            $stmt->execute([
                $nama_lengkap, 
                $email, 
                $nisn, 
                $hashed_password, 
                $nomor_pendaftaran,
                get_setting($pdo, 'tahun_ajaran_aktif')
            ]);
            
            // Kirim email konfirmasi
            send_registration_confirmation($email, $nama_lengkap, $nomor_pendaftaran);
            
            $success_message = "Registrasi berhasil! Silakan <a href='login.php'>login</a>.";
        } catch (PDOException $e) {
            $errors[] = "Database error: " . $e->getMessage();
        }
    }
}
?>

<?php include 'includes/header.php'; ?>

<div class="card form-container">
    <h2>Registrasi Akun Siswa</h2>

    <?php if (!empty($errors)):
        echo '<div class="alert alert-danger"><p>' . htmlspecialchars($errors[0]) . '</p></div>';
    endif; ?>

    <?php if ($success_message): ?>
        <div class="alert alert-success">
            <p><?= $success_message ?></p>
        </div>
    <?php elseif ($registration_open): ?>
        <form action="register.php" method="post">
            <div class="form-group">
                <label for="nama_lengkap">Nama Lengkap:</label>
                <input type="text" id="nama_lengkap" name="nama_lengkap" required>
            </div>
            <div class="form-group">
                <label for="email">Email:</label>
                <input type="email" id="email" name="email" required>
            </div>
            <div class="form-group">
                <label for="nisn">NISN:</label>
                <input type="text" id="nisn" name="nisn" required>
            </div>
            <div class="form-group">
                <label for="password">Password:</label>
                <input type="password" id="password" name="password" required>
            </div>
            <div class="form-group">
                <label for="password_confirm">Konfirmasi Password:</label>
                <input type="password" id="password_confirm" name="password_confirm" required>
            </div>
            <button type="submit" class="btn">Register</button>
        </form>
        <p class="text-center mt-2">Sudah punya akun? <a href="login.php">Login di sini</a>.</p>
    <?php else: ?>
        <p>Saat ini Anda tidak dapat melakukan pendaftaran.</p>
        <p><?= get_registration_status_message($pdo) ?></p>
        <p class="text-center mt-2"><a href="index.php" class="btn">Kembali ke Beranda</a></p>
    <?php endif; ?>
</div>

<?php include 'includes/footer.php'; ?>
