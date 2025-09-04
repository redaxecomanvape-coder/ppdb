<?php
require_once 'config/database.php';

// Hancurkan semua data session
session_destroy();

// Redirect ke halaman utama
header('Location: index.php');
exit;
?>