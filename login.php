<?php
require_once 'config/database.php';
require_once 'utils/registration_status.php';

$student_errors = [];
$admin_errors = [];

// Redirect jika sudah login
if (isset($_SESSION['user_id'])) {
    if ($_SESSION['role'] === 'siswa') {
        header('Location: dashboard.php');
    } else if ($_SESSION['role'] === 'admin') {
        header('Location: admin/index.php');
    }
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $form_type = $_POST['form_type'] ?? '';

    if ($form_type === 'student_login') {
        $login_identifier = trim($_POST['login_identifier']);
        $password = $_POST['password'];

        if (empty($login_identifier) || empty($password)) {
            $student_errors[] = 'Email/NISN dan password wajib diisi.';
        } else {
            $stmt = $pdo->prepare("SELECT * FROM users WHERE (email = ? OR nisn = ?) AND role = 'siswa'");
            $stmt->execute([$login_identifier, $login_identifier]);
            $user = $stmt->fetch(PDO::FETCH_ASSOC);

            if ($user && password_verify($password, $user['password'])) {
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['role'] = $user['role'];
                $_SESSION['nama_lengkap'] = $user['nama_lengkap'];
                header('Location: dashboard.php');
                exit;
            } else {
                $student_errors[] = 'Email/NISN atau password salah.';
            }
        }
    } else if ($form_type === 'admin_login') {
        $email = trim($_POST['admin_email']);
        $password = $_POST['admin_password'];

        if (empty($email) || empty($password)) {
            $admin_errors[] = 'Email dan password wajib diisi.';
        } else {
            $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ? AND role = 'admin'");
            $stmt->execute([$email]);
            $admin = $stmt->fetch(PDO::FETCH_ASSOC);

            if ($admin && password_verify($password, $admin['password'])) {
                $_SESSION['user_id'] = $admin['id'];
                $_SESSION['role'] = $admin['role'];
                $_SESSION['nama_lengkap'] = $admin['nama_lengkap'];
                header('Location: admin/index.php');
                exit;
            } else {
                $admin_errors[] = 'Email atau password salah.';
            }
        }
    }
}
?>

<?php include 'includes/header.php'; ?>

<div class="card text-center">
    <h1>Login PPDB</h1>
    <p>Silakan pilih jenis login di bawah ini:</p>
</div>

<div class="login-container">
    <div class="card login-card">
        <h2>Login Siswa</h2>

        <?php if (!empty($student_errors)): ?>
            <div class="alert alert-danger">
                <p><?= htmlspecialchars($student_errors[0]) ?></p>
            </div>
        <?php endif; ?>

        <form action="login.php" method="post">
            <input type="hidden" name="form_type" value="student_login">
            <div class="form-group">
                <label for="login_identifier">Email atau NISN:</label>
                <input type="text" id="login_identifier" name="login_identifier" required>
            </div>
            <div class="form-group">
                <label for="password">Password:</label>
                <input type="password" id="password" name="password" required>
            </div>
            <button type="submit" class="btn">Login Siswa</button>
        </form>
        <p class="text-center mt-2">Belum punya akun? <a href="register.php">Daftar di sini</a>.</p>
        
        <?php if (!is_registration_open($pdo)): ?>
            <div class="alert alert-info" style="margin-top: 20px;">
                <p><?= get_registration_status_message($pdo) ?></p>
            </div>
        <?php endif; ?>
    </div>

    <div class="card login-card">
        <h2>Login Admin</h2>

        <?php if (!empty($admin_errors)): ?>
            <div class="alert alert-danger">
                <p><?= htmlspecialchars($admin_errors[0]) ?></p>
            </div>
        <?php endif; ?>

        <form action="login.php" method="post">
            <input type="hidden" name="form_type" value="admin_login">
            <div class="form-group">
                <label for="admin_email">Email (Username):</label>
                <input type="text" id="admin_email" name="admin_email" required value="admin">
            </div>
            <div class="form-group">
                <label for="admin_password">Password:</label>
                <input type="password" id="admin_password" name="admin_password" required>
            </div>
            <button type="submit" class="btn">Login Admin</button>
        </form>
    </div>
</div>

<?php include 'includes/footer.php'; ?>