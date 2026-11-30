<?php
// insert.php - Menambahkan data pendaftaran ke tabel sija2
require_once __DIR__ . '/conn.php';
require_once __DIR__ . '/apload.php';

function insert_data($link, $nama, $email, $website, $comment, $gender, $gambar) {
    $stmt = mysqli_prepare($link, "INSERT INTO sija2 (NAMA, EMAIL, WEBSITE, COMMENT, GENDER, GAMBAR) VALUES (?, ?, ?, ?, ?, ?)");
    if ($stmt) {
        mysqli_stmt_bind_param($stmt, "ssssss", $nama, $email, $website, $comment, $gender, $gambar);
        $result = mysqli_stmt_execute($stmt);
        mysqli_stmt_close($stmt);
        return $result;
    }
    return false;
}

// Jika file insert.php dipanggil langsung via form submission
if (isset($_SERVER['REQUEST_METHOD']) && $_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['direct_insert'])) {
    $nama    = isset($_POST['name']) ? trim($_POST['name']) : '';
    $email   = isset($_POST['email']) ? trim($_POST['email']) : '';
    $website = isset($_POST['website']) ? trim($_POST['website']) : '';
    $comment = isset($_POST['comment']) ? trim($_POST['comment']) : '';
    $gender  = isset($_POST['gender']) ? trim($_POST['gender']) : '';

    $upload = upload_gambar('fileToUpload');
    if ($upload['status']) {
        $gambar = $upload['fileName'];
        if (insert_data($link, $nama, $email, $website, $comment, $gender, $gambar)) {
            header("Location: index.php?status=success");
            exit;
        } else {
            die("Gagal menyimpan ke database: " . mysqli_error($link));
        }
    } else {
        die("Upload gagal: " . $upload['message']);
    }
}
?>
