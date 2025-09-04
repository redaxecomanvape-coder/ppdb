<?php

echo "--- Pembuat Hash Password Admin ---\n";
echo "Ini akan membuat hash Bcrypt yang kompatibel dengan aplikasi PPDB Anda.\n";

// Meminta password baru dari pengguna melalui CLI
// Menggunakan readline() untuk input CLI
// Jika tidak aktif, Anda bisa menggunakan fgets(STDIN) sebagai alternatif.
if (function_exists('readline')) {
    $newPassword = readline("Masukkan password baru untuk admin: ");
} else {
    echo "Masukkan password baru untuk admin: ";
    $newPassword = trim(fgets(STDIN));
}


if (empty($newPassword)) {
    echo "Password tidak boleh kosong.\n";
    exit(1);
}

// Menghasilkan hash Bcrypt
$hashedPassword = password_hash($newPassword, PASSWORD_DEFAULT);

if ($hashedPassword === false) {
    echo "Gagal membuat hash password. Terjadi kesalahan.\n";
    exit(1);
}

echo "\nHash password baru Anda adalah:\n";
echo $hashedPassword . "\n\n";

echo "Pilihan untuk memperbarui password admin di database:\n";
echo "---------------------------------------------------\n";

echo "1. Jalankan perintah SQL berikut di phpMyAdmin atau klien MySQL Anda:\n";
echo "   " . "UPDATE users SET password = '" . $hashedPassword . "' WHERE email = 'admin' AND role = 'admin';\n\n";

echo "2. Jalankan perintah bash berikut (membutuhkan klien 'mysql' di PATH Anda):\n";
echo "   " . "mysql -u root -p [PASSWORD_MYSQL_ANDA] ppdb -e \"UPDATE users SET password = '" . $hashedPassword . "' WHERE email = 'admin' AND role = 'admin';\"\n";
echo "   (Ganti '[PASSWORD_MYSQL_ANDA]' dengan password user MySQL Anda, biasanya kosong untuk 'root' di XAMPP)\n\n";

echo "Pastikan untuk mengganti 'admin' dengan email admin yang benar jika Anda telah mengubahnya.\n";

?>