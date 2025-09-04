<?php

echo "--- Pembuat Perintah Bash untuk Mengubah Password Admin ---\\n";
echo "Skrip ini akan menghasilkan perintah bash untuk memperbarui password admin di database.\\n";

// Meminta password baru dari pengguna melalui CLI
if (function_exists('readline')) {
    $newAdminPassword = readline("Masukkan password BARU untuk admin: ");
} else {
    echo "Masukkan password BARU untuk admin: ";
    $newAdminPassword = trim(fgets(STDIN));
}

if (empty($newAdminPassword)) {
    echo "Password tidak boleh kosong. Proses dibatalkan.\\n";
    exit(1);
}

// Menghasilkan hash Bcrypt dari password baru
$hashedNewPassword = password_hash($newAdminPassword, PASSWORD_DEFAULT);

if ($hashedNewPassword === false) {
    echo "Gagal membuat hash password. Terjadi kesalahan.\\n";
    exit(1);
}

echo "\\nHash password baru Anda adalah: " . $hashedNewPassword . "\\n\\n";

echo "Salin dan jalankan perintah bash berikut di terminal Anda:\\n";
echo "-------------------------------------------------------------------------------------------------------------------\\n";
echo "mysql -u root -p [PASSWORD_MYSQL_ANDA] ppdb -e \"UPDATE users SET password = '" . $hashedNewPassword . "' WHERE email = 'admin' AND role = 'admin';\\"
";
echo "-------------------------------------------------------------------------------------------------------------------\\n";
echo "\\n";
echo "CATATAN PENTING:\\n";
echo "1. Ganti '[PASSWORD_MYSQL_ANDA]' dengan password user MySQL Anda (biasanya kosong untuk user 'root' di XAMPP).\\n";
echo "2. Ganti 'admin' dengan email admin yang benar jika Anda telah mengubahnya di database.\\n";
echo "3. Pastikan klien 'mysql' terinstal dan ada di PATH sistem Anda.\\n";
echo "4. Perintah ini akan langsung mengubah password di database Anda.\\n";

?>