<?php
session_start();  // Mulai session

// Hapus semua data session
session_unset();

// Hancurkan session
session_destroy();

// Redirect ke index.php
header("Location: index.php");
exit;
?>
