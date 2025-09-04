<?php
require_once 'includes/auth.php';
require_once 'vendor/fpdf/fpdf.php';

$user_id = require_login('siswa');

// Ambil data lengkap user
$stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
$stmt->execute([$user_id]);
$siswa = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$siswa) {
    die('Siswa tidak ditemukan.');
}

class PDF extends FPDF
{
    // Page header
    function Header()
    {
        // Logo (jika ada)
        // $this->Image('logo.png',10,6,30);
        $this->SetFont('Arial','B',15);
        $this->Cell(0,10,'Bukti Pendaftaran Peserta Didik Baru',0,1,'C');
        $this->SetFont('Arial','',12);
        $this->Cell(0,10,'Tahun Ajaran ' . htmlspecialchars($_SESSION['tahun_ajaran_aktif'] ?? '2025/2026'),0,1,'C');
        $this->Ln(10);
    }

    // Page footer
    function Footer()
    {
        $this->SetY(-15);
        $this->SetFont('Arial','I',8);
        $this->Cell(0,10,'Halaman '.$this->PageNo().'/{nb}',0,0,'C');
    }

    // Tabel data
    function DataRow($label, $value)
    {
        $this->SetFont('Arial','B',11);
        $this->Cell(60, 10, $label, 1, 0, 'L');
        $this->SetFont('','',11);
        $this->Cell(0, 10, $value, 1, 1, 'L');
    }
}

// Ambil tahun ajaran dari session atau database
$_SESSION['tahun_ajaran_aktif'] = get_setting($pdo, 'tahun_ajaran_aktif');

$pdf = new PDF();
$pdf->AliasNbPages();
$pdf->AddPage();
$pdf->SetFont('Arial','',11);

$pdf->DataRow('Nomor Pendaftaran', htmlspecialchars($siswa['nomor_pendaftaran']));
$pdf->DataRow('Nama Lengkap', htmlspecialchars($siswa['nama_lengkap']));
$pdf->DataRow('NISN', htmlspecialchars($siswa['nisn']));
$pdf->DataRow('Email', htmlspecialchars($siswa['email']));
$pdf->DataRow('Asal Sekolah', htmlspecialchars($siswa['asal_sekolah']));
$pdf->DataRow('Pilihan Jurusan', htmlspecialchars($siswa['pilihan_jurusan']));

$pdf->Ln(10);

// Status Pendaftaran
$pdf->SetFont('Arial','B',12);
$pdf->Cell(0,10,'Status Pendaftaran',0,1,'C');

// Set warna berdasarkan status
switch ($siswa['status_pendaftaran']) {
    case 'Diterima':
        $pdf->SetTextColor(0, 128, 0);
        break;
    case 'Ditolak':
        $pdf->SetTextColor(255, 0, 0);
        break;
    default:
        $pdf->SetTextColor(0, 0, 255);
        break;
}

$pdf->SetFont('Arial','B',16);
$pdf->Cell(0, 10, strtoupper(htmlspecialchars($siswa['status_pendaftaran'])), 1, 1, 'C');
$pdf->SetTextColor(0,0,0);

$pdf->Ln(10);
$pdf->SetFont('Arial','I',9);
$pdf->MultiCell(0,5,'Ini adalah bukti pendaftaran yang sah. Harap simpan dokumen ini dengan baik. Anda dapat mencetak ulang dokumen ini dari halaman dashboard Anda selama periode pendaftaran masih aktif.');

$pdf->Output('I', 'bukti_pendaftaran_'.htmlspecialchars($siswa['nisn']).'.pdf');

?>