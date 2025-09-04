<?php
require_once 'includes/auth.php';
$user_id = require_login('siswa');

// Ambil data user saat ini untuk diisi ke form
$stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
$stmt->execute([$user_id]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);

$errors = [];
$success_message = '';
$validation_errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Ambil semua data dari form
    $data = [
        'jenis_kelamin' => $_POST['jenis_kelamin'] ?? null,
        'tempat_lahir' => trim($_POST['tempat_lahir']) ?? null,
        'tanggal_lahir' => $_POST['tanggal_lahir'] ?? null,
        'agama' => trim($_POST['agama']) ?? null,
        'alamat' => trim($_POST['alamat']) ?? null,
        'no_hp' => trim($_POST['no_hp']) ?? null,
        'asal_sekolah' => trim($_POST['asal_sekolah']) ?? null,
        'nama_ayah' => trim($_POST['nama_ayah']) ?? null,
        'pekerjaan_ayah' => trim($_POST['pekerjaan_ayah']) ?? null,
        'penghasilan_ayah' => $_POST['penghasilan_ayah'] ?? null,
        'no_hp_ayah' => trim($_POST['no_hp_ayah']) ?? null,
        'nama_ibu' => trim($_POST['nama_ibu']) ?? null,
        'pekerjaan_ibu' => trim($_POST['pekerjaan_ibu']) ?? null,
        'penghasilan_ibu' => $_POST['penghasilan_ibu'] ?? null,
        'no_hp_ibu' => trim($_POST['no_hp_ibu']) ?? null,
        'alamat_orang_tua' => trim($_POST['alamat_orang_tua']) ?? null,
        'pilihan_jurusan' => $_POST['pilihan_jurusan'] ?? null,
    ];

    // Validasi data
    if (empty($data['jenis_kelamin'])) $validation_errors[] = 'Jenis kelamin wajib diisi.';
    if (empty($data['tempat_lahir'])) $validation_errors[] = 'Tempat lahir wajib diisi.';
    if (empty($data['tanggal_lahir'])) $validation_errors[] = 'Tanggal lahir wajib diisi.';
    if (empty($data['agama'])) $validation_errors[] = 'Agama wajib diisi.';
    if (empty($data['alamat'])) $validation_errors[] = 'Alamat siswa wajib diisi.';
    if (empty($data['no_hp'])) $validation_errors[] = 'No. HP siswa wajib diisi.';
    elseif (!preg_match('/^[0-9+\-\s()]+$/', $data['no_hp'])) $validation_errors[] = 'Format no. HP siswa tidak valid.';
    if (empty($data['asal_sekolah'])) $validation_errors[] = 'Asal sekolah wajib diisi.';
    if (empty($data['nama_ayah'])) $validation_errors[] = 'Nama ayah wajib diisi.';
    if (empty($data['pekerjaan_ayah'])) $validation_errors[] = 'Pekerjaan ayah wajib diisi.';
    if (empty($data['penghasilan_ayah'])) $validation_errors[] = 'Penghasilan ayah wajib diisi.';
    if (empty($data['no_hp_ayah'])) $validation_errors[] = 'No. HP ayah wajib diisi.';
    elseif (!preg_match('/^[0-9+\-\s()]+$/', $data['no_hp_ayah'])) $validation_errors[] = 'Format no. HP ayah tidak valid.';
    if (empty($data['nama_ibu'])) $validation_errors[] = 'Nama ibu wajib diisi.';
    if (empty($data['pekerjaan_ibu'])) $validation_errors[] = 'Pekerjaan ibu wajib diisi.';
    if (empty($data['penghasilan_ibu'])) $validation_errors[] = 'Penghasilan ibu wajib diisi.';
    if (empty($data['no_hp_ibu'])) $validation_errors[] = 'No. HP ibu wajib diisi.';
    elseif (!preg_match('/^[0-9+\-\s()]+$/', $data['no_hp_ibu'])) $validation_errors[] = 'Format no. HP ibu tidak valid.';
    if (empty($data['alamat_orang_tua'])) $validation_errors[] = 'Alamat orang tua wajib diisi.';
    if (empty($data['pilihan_jurusan'])) $validation_errors[] = 'Pilihan jurusan wajib diisi.';

    // Proses Upload File
    $upload_dir = 'uploads/' . $user_id . '/';
    if (!is_dir($upload_dir)) {
        mkdir($upload_dir, 0777, true);
    }

    $allowed_files = [
        'ijazah' => ['application/pdf', 'image/jpeg', 'image/png'],
        'akta_kelahiran' => ['application/pdf', 'image/jpeg', 'image/png'],
        'foto_siswa' => ['image/jpeg', 'image/png'],
        'kartu_keluarga' => ['application/pdf', 'image/jpeg', 'image/png'],
    ];

    $uploaded_files_path = [];
    $file_errors = [];

    foreach ($allowed_files as $key => $types) {
        if (isset($_FILES[$key]) && $_FILES[$key]['error'] === UPLOAD_ERR_OK) {
            $file = $_FILES[$key];
            if ($file['size'] > 2000000) { // 2MB
                $file_errors[] = "Ukuran file $key terlalu besar (maks 2MB).";
                continue;
            }
            
            // Periksa tipe file berdasarkan ekstensi
            $file_extension = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
            $allowed_extensions = [
                'ijazah' => ['pdf', 'jpg', 'jpeg', 'png'],
                'akta_kelahiran' => ['pdf', 'jpg', 'jpeg', 'png'],
                'foto_siswa' => ['jpg', 'jpeg', 'png'],
                'kartu_keluarga' => ['pdf', 'jpg', 'jpeg', 'png'],
            ];
            
            if (!in_array($file_extension, $allowed_extensions[$key])) {
                $file_errors[] = "Tipe file $key tidak valid. File yang diizinkan: " . implode(', ', $allowed_extensions[$key]);
                continue;
            }

            $filename = uniqid() . '-' . basename($file['name']);
            $filepath = $upload_dir . $filename;

            if (move_uploaded_file($file['tmp_name'], $filepath)) {
                $uploaded_files_path[$key] = $filepath;
            } else {
                $file_errors[] = "Gagal mengupload file $key.";
            }
        }
    }

    // Gabungkan semua error
    $errors = array_merge($validation_errors, $file_errors);

    if (empty($errors)) {
        try {
            $pdo->beginTransaction();

            // Update data user
            $sql = "UPDATE users SET 
                jenis_kelamin = :jenis_kelamin, tempat_lahir = :tempat_lahir, tanggal_lahir = :tanggal_lahir, agama = :agama, alamat = :alamat, no_hp = :no_hp, asal_sekolah = :asal_sekolah, nama_ayah = :nama_ayah, pekerjaan_ayah = :pekerjaan_ayah, penghasilan_ayah = :penghasilan_ayah, no_hp_ayah = :no_hp_ayah, nama_ibu = :nama_ibu, pekerjaan_ibu = :pekerjaan_ibu, penghasilan_ibu = :penghasilan_ibu, no_hp_ibu = :no_hp_ibu, alamat_orang_tua = :alamat_orang_tua, pilihan_jurusan = :pilihan_jurusan
                WHERE id = :id";
            $stmt = $pdo->prepare($sql);
            $data['id'] = $user_id;
            $stmt->execute($data);

            // Simpan path file ke tabel documents
            foreach ($uploaded_files_path as $type => $path) {
                // Hapus data lama jika ada, lalu insert yang baru
                $del_stmt = $pdo->prepare("DELETE FROM documents WHERE user_id = ? AND document_type = ?");
                $del_stmt->execute([$user_id, $type]);
                
                $doc_stmt = $pdo->prepare("INSERT INTO documents (user_id, document_type, file_path) VALUES (?, ?, ?)");
                $doc_stmt->execute([$user_id, $type, $path]);
            }

            $pdo->commit();
            $success_message = 'Data Anda berhasil disimpan!';
            // Refresh data user
            $stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
            $stmt->execute([$user_id]);
            $user = $stmt->fetch(PDO::FETCH_ASSOC);

        } catch (Exception $e) {
            $pdo->rollBack();
            $errors[] = 'Terjadi kesalahan saat menyimpan data: ' . $e->getMessage();
        }
    }
}

// Ambil dokumen yang sudah diupload
$stmt_docs = $pdo->prepare("SELECT document_type, file_path FROM documents WHERE user_id = ?");
$stmt_docs->execute([$user_id]);
$documents = $stmt_docs->fetchAll(PDO::FETCH_KEY_PAIR);

?>

<?php include 'includes/header.php'; ?>

<h2>Formulir Pendaftaran</h2>
<a href="dashboard.php">Kembali ke Dashboard</a>

<?php if (!empty($errors)): ?>
    <div class="errors">
        <h3>Error:</h3>
        <ul>
        <?php foreach ($errors as $error): ?>
            <li><?= htmlspecialchars($error) ?></li>
        <?php endforeach; ?>
        </ul>
    </div>
<?php endif; ?>

<?php if ($success_message): ?>
    <div class="success"><p><?= htmlspecialchars($success_message) ?></p></div>
<?php endif; ?>

<form action="formulir.php" method="post" enctype="multipart/form-data">
    
    <table class="form-table">
        <tr>
            <th colspan="2"><h3>Data Pribadi Siswa</h3></th>
        </tr>
        <tr>
            <td class="label-cell"><label>Nama Lengkap</label></td>
            <td><strong><?= htmlspecialchars($user['nama_lengkap']) ?></strong></td>
        </tr>
        <tr>
            <td class="label-cell"><label>Email</label></td>
            <td><strong><?= htmlspecialchars($user['email']) ?></strong></td>
        </tr>
        <tr>
            <td class="label-cell"><label>NISN</label></td>
            <td><strong><?= htmlspecialchars($user['nisn']) ?></strong></td>
        </tr>
        <tr>
            <td class="label-cell"><label>Jenis Kelamin *</label></td>
            <td>
                <input type="radio" name="jenis_kelamin" value="Laki-laki" <?= ($user['jenis_kelamin'] ?? '') == 'Laki-laki' ? 'checked' : '' ?>> Laki-laki
                <input type="radio" name="jenis_kelamin" value="Perempuan" <?= ($user['jenis_kelamin'] ?? '') == 'Perempuan' ? 'checked' : '' ?>> Perempuan
            </td>
        </tr>
        <tr>
            <td class="label-cell"><label for="tempat_lahir">Tempat Lahir *</label></td>
            <td><input type="text" id="tempat_lahir" name="tempat_lahir" value="<?= htmlspecialchars($user['tempat_lahir'] ?? '') ?>" required></td>
        </tr>
        <tr>
            <td class="label-cell"><label for="tanggal_lahir">Tanggal Lahir *</label></td>
            <td><input type="date" id="tanggal_lahir" name="tanggal_lahir" value="<?= htmlspecialchars($user['tanggal_lahir'] ?? '') ?>" required></td>
        </tr>
        <tr>
            <td class="label-cell"><label for="agama">Agama *</label></td>
            <td><input type="text" id="agama" name="agama" value="<?= htmlspecialchars($user['agama'] ?? '') ?>" required></td>
        </tr>
        <tr>
            <td class="label-cell"><label for="alamat">Alamat Siswa *</label></td>
            <td><textarea id="alamat" name="alamat" required><?= htmlspecialchars($user['alamat'] ?? '') ?></textarea></td>
        </tr>
        <tr>
            <td class="label-cell"><label for="no_hp">No. HP Siswa *</label></td>
            <td><input type="tel" id="no_hp" name="no_hp" value="<?= htmlspecialchars($user['no_hp'] ?? '') ?>" required></td>
        </tr>
        <tr>
            <td class="label-cell"><label for="asal_sekolah">Asal Sekolah *</label></td>
            <td><input type="text" id="asal_sekolah" name="asal_sekolah" value="<?= htmlspecialchars($user['asal_sekolah'] ?? '') ?>" required></td>
        </tr>

        <tr>
            <th colspan="2"><h3>Data Orang Tua / Wali</h3></th>
        </tr>
        <tr>
            <td class="label-cell"><label for="nama_ayah">Nama Ayah *</label></td>
            <td><input type="text" id="nama_ayah" name="nama_ayah" value="<?= htmlspecialchars($user['nama_ayah'] ?? '') ?>" required></td>
        </tr>
        <tr>
            <td class="label-cell"><label for="pekerjaan_ayah">Pekerjaan Ayah *</label></td>
            <td><input type="text" id="pekerjaan_ayah" name="pekerjaan_ayah" value="<?= htmlspecialchars($user['pekerjaan_ayah'] ?? '') ?>" required></td>
        </tr>
        <tr>
            <td class="label-cell"><label for="penghasilan_ayah">Penghasilan Ayah *</label></td>
            <td>
                <select id="penghasilan_ayah" name="penghasilan_ayah" required>
                    <option value="">-- Pilih Penghasilan --</option>
                    <option value="< 1 Juta" <?= ($user['penghasilan_ayah'] ?? '') == '< 1 Juta' ? 'selected' : '' ?>> &lt; 1 Juta</option>
                    <option value="1-3 Juta" <?= ($user['penghasilan_ayah'] ?? '') == '1-3 Juta' ? 'selected' : '' ?>>1-3 Juta</option>
                    <option value="3-5 Juta" <?= ($user['penghasilan_ayah'] ?? '') == '3-5 Juta' ? 'selected' : '' ?>>3-5 Juta</option>
                    <option value="> 5 Juta" <?= ($user['penghasilan_ayah'] ?? '') == '> 5 Juta' ? 'selected' : '' ?>> &gt; 5 Juta</option>
                </select>
            </td>
        </tr>
        <tr>
            <td class="label-cell"><label for="no_hp_ayah">No. HP Ayah *</label></td>
            <td><input type="tel" id="no_hp_ayah" name="no_hp_ayah" value="<?= htmlspecialchars($user['no_hp_ayah'] ?? '') ?>" required></td>
        </tr>
        <tr>
            <td class="label-cell"><label for="nama_ibu">Nama Ibu *</label></td>
            <td><input type="text" id="nama_ibu" name="nama_ibu" value="<?= htmlspecialchars($user['nama_ibu'] ?? '') ?>" required></td>
        </tr>
        <tr>
            <td class="label-cell"><label for="pekerjaan_ibu">Pekerjaan Ibu *</label></td>
            <td><input type="text" id="pekerjaan_ibu" name="pekerjaan_ibu" value="<?= htmlspecialchars($user['pekerjaan_ibu'] ?? '') ?>" required></td>
        </tr>
        <tr>
            <td class="label-cell"><label for="penghasilan_ibu">Penghasilan Ibu *</label></td>
            <td>
                <select id="penghasilan_ibu" name="penghasilan_ibu" required>
                    <option value="">-- Pilih Penghasilan --</option>
                    <option value="< 1 Juta" <?= ($user['penghasilan_ibu'] ?? '') == '< 1 Juta' ? 'selected' : '' ?>> &lt; 1 Juta</option>
                    <option value="1-3 Juta" <?= ($user['penghasilan_ibu'] ?? '') == '1-3 Juta' ? 'selected' : '' ?>>1-3 Juta</option>
                    <option value="3-5 Juta" <?= ($user['penghasilan_ibu'] ?? '') == '3-5 Juta' ? 'selected' : '' ?>>3-5 Juta</option>
                    <option value="> 5 Juta" <?= ($user['penghasilan_ibu'] ?? '') == '> 5 Juta' ? 'selected' : '' ?>> &gt; 5 Juta</option>
                </select>
            </td>
        </tr>
        <tr>
            <td class="label-cell"><label for="no_hp_ibu">No. HP Ibu *</label></td>
            <td><input type="tel" id="no_hp_ibu" name="no_hp_ibu" value="<?= htmlspecialchars($user['no_hp_ibu'] ?? '') ?>" required></td>
        </tr>
        <tr>
            <td class="label-cell"><label for="alamat_orang_tua">Alamat Orang Tua *</label></td>
            <td><textarea id="alamat_orang_tua" name="alamat_orang_tua" required><?= htmlspecialchars($user['alamat_orang_tua'] ?? '') ?></textarea></td>
        </tr>

        <tr>
            <th colspan="2"><h3>Data Sekolah Tujuan</h3></th>
        </tr>
        <tr>
            <td class="label-cell"><label for="pilihan_jurusan">Pilihan Jurusan *</label></td>
            <td>
                <select id="pilihan_jurusan" name="pilihan_jurusan" required>
                    <option value="">-- Pilih Jurusan --</option>
                    <option value="IPA" <?= ($user['pilihan_jurusan'] ?? '') == 'IPA' ? 'selected' : '' ?>>IPA</option>
                    <option value="IPS" <?= ($user['pilihan_jurusan'] ?? '') == 'IPS' ? 'selected' : '' ?>>IPS</option>
                    <option value="Bahasa" <?= ($user['pilihan_jurusan'] ?? '') == 'Bahasa' ? 'selected' : '' ?>>Bahasa</option>
                </select>
            </td>
        </tr>

        <tr>
            <th colspan="2"><h3>Upload Dokumen (PDF/JPG/PNG, maks 2MB) *</h3></th>
        </tr>
        <tr>
            <td class="label-cell"><label for="ijazah">Ijazah/Rapor Terakhir</label></td>
            <td>
                <input type="file" id="ijazah" name="ijazah" accept=".pdf,.jpg,.jpeg,.png">
                <?php if(isset($documents['ijazah'])): ?><a href="<?= htmlspecialchars($documents['ijazah']) ?>" target="_blank">Lihat file</a><?php endif; ?>
            </td>
        </tr>
        <tr>
            <td class="label-cell"><label for="akta_kelahiran">Akta Kelahiran</label></td>
            <td>
                <input type="file" id="akta_kelahiran" name="akta_kelahiran" accept=".pdf,.jpg,.jpeg,.png">
                <?php if(isset($documents['akta_kelahiran'])): ?><a href="<?= htmlspecialchars($documents['akta_kelahiran']) ?>" target="_blank">Lihat file</a><?php endif; ?>
            </td>
        </tr>
        <tr>
            <td class="label-cell"><label for="foto_siswa">Foto Siswa</label></td>
            <td>
                <input type="file" id="foto_siswa" name="foto_siswa" accept=".jpg,.jpeg,.png">
                <?php if(isset($documents['foto_siswa'])): ?><a href="<?= htmlspecialchars($documents['foto_siswa']) ?>" target="_blank">Lihat file</a><?php endif; ?>
            </td>
        </tr>
        <tr>
            <td class="label-cell"><label for="kartu_keluarga">Kartu Keluarga</label></td>
            <td>
                <input type="file" id="kartu_keluarga" name="kartu_keluarga" accept=".pdf,.jpg,.jpeg,.png">
                <?php if(isset($documents['kartu_keluarga'])): ?><a href="<?= htmlspecialchars($documents['kartu_keluarga']) ?>" target="_blank">Lihat file</a><?php endif; ?>
            </td>
        </tr>
        <tr>
            <td></td>
            <td><br><button type="submit" class="btn">Simpan Data</button></td>
        </tr>
    </table>
</form>

<?php include 'includes/footer.php'; ?>

<style>
form div { margin-bottom: 10px; }
label { display: block; margin-bottom: 5px; }
input[type="text"], input[type="email"], input[type="password"], input[type="date"], input[type="tel"], textarea, select {
    width: 100%;
    padding: 8px;
    box-sizing: border-box;
}
.errors { color: red; border: 1px solid red; padding: 10px; margin-bottom: 15px; }
.errors h3 { margin-top: 0; }
.errors ul { margin: 0; padding-left: 20px; }
.success { color: green; border: 1px solid green; padding: 10px; margin-bottom: 15px; }
</style>
