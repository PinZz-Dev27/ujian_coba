<?php
// apload.php - Logika mengunggah gambar ke folder uploads

function upload_gambar($inputName = 'fileToUpload') {
    $targetDir = __DIR__ . "/uploads/";
    
    // Buat folder uploads jika belum ada
    if (!is_dir($targetDir)) {
        mkdir($targetDir, 0777, true);
    }

    if (!isset($_FILES[$inputName]) || $_FILES[$inputName]['error'] == UPLOAD_ERR_NO_FILE) {
        return ["status" => false, "message" => "Pilih file gambar terlebih dahulu."];
    }

    $file = $_FILES[$inputName];

    // Cek error upload
    if ($file['error'] !== UPLOAD_ERR_OK) {
        return ["status" => false, "message" => "Terjadi kesalahan saat mengunggah file (Kode: " . $file['error'] . ")."];
    }

    $imageFileType = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    $allowedTypes = ['jpg', 'jpeg', 'png', 'gif', 'webp'];

    // Verifikasi gambar
    $check = getimagesize($file['tmp_name']);
    if ($check === false) {
        return ["status" => false, "message" => "File yang dipilih bukan gambar yang valid."];
    }

    // Cek tipe file
    if (!in_array($imageFileType, $allowedTypes)) {
        return ["status" => false, "message" => "Hanya file JPG, JPEG, PNG, GIF, dan WEBP yang diperbolehkan."];
    }

    // Batas ukuran 5MB
    if ($file['size'] > 5 * 1024 * 1024) {
        return ["status" => false, "message" => "Ukuran file terlalu besar (maksimal 5MB)."];
    }

    // Nama file unik agar tidak bertabrakan
    $newFileName = time() . "_" . uniqid() . "." . $imageFileType;
    $targetFilePath = $targetDir . $newFileName;

    if (move_uploaded_file($file['tmp_name'], $targetFilePath)) {
        return ["status" => true, "fileName" => $newFileName];
    } else {
        return ["status" => false, "message" => "Gagal memindahkan file ke folder uploads."];
    }
}
?>
