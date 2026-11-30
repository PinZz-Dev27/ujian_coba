<?php
// delete.php - Menghapus data pendaftar dari database dan file gambar terkait
require_once __DIR__ . '/conn.php';

$no = 0;
if (isset($_GET['id'])) {
    $no = intval($_GET['id']);
} elseif (isset($_GET['no'])) {
    $no = intval($_GET['no']);
} elseif (isset($_POST['id'])) {
    $no = intval($_POST['id']);
} elseif (isset($_POST['no'])) {
    $no = intval($_POST['no']);
}

if ($no > 0) {
    // 1. Ambil data file gambar terlebih dahulu
    $stmt = mysqli_prepare($link, "SELECT GAMBAR FROM sija2 WHERE `NO` = ?");
    if ($stmt) {
        mysqli_stmt_bind_param($stmt, "i", $no);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_bind_result($stmt, $gambar);
        if (mysqli_stmt_fetch($stmt)) {
            // Hapus file fisik dari folder uploads jika ada
            if (!empty($gambar)) {
                $filePath = __DIR__ . "/uploads/" . $gambar;
                if (file_exists($filePath)) {
                    unlink($filePath);
                }
            }
        }
        mysqli_stmt_close($stmt);
    }

    // 2. Hapus data dari tabel sija2
    $stmtDel = mysqli_prepare($link, "DELETE FROM sija2 WHERE `NO` = ?");
    if ($stmtDel) {
        mysqli_stmt_bind_param($stmtDel, "i", $no);
        mysqli_stmt_execute($stmtDel);
        mysqli_stmt_close($stmtDel);
    }
}

// Redirect kembali ke index
header("Location: index.php");
exit;
?>
