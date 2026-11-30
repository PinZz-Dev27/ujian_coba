<?php
// select.php - Menampilkan data dari tabel sija2
require_once __DIR__ . '/conn.php';

$query = "SELECT * FROM sija2 ORDER BY `NO` DESC";
$result = mysqli_query($link, $query);

if (!$result) {
    echo "<p>Gagal mengambil data: " . mysqli_error($link) . "</p>";
} else {
    if (mysqli_num_rows($result) > 0) {
        echo "<table border='1' cellpadding='8' cellspacing='0' style='border-collapse: collapse; margin-top: 10px;'>";
        echo "<thead>";
        echo "<tr bgcolor='#f2f2f2'>";
        echo "<th>No</th>";
        echo "<th>Gambar</th>";
        echo "<th>Name</th>";
        echo "<th>E-mail</th>";
        echo "<th>Website</th>";
        echo "<th>Comment</th>";
        echo "<th>Gender</th>";
        echo "<th>Aksi</th>";
        echo "</tr>";
        echo "</thead>";
        echo "<tbody>";

        $i = 1;
        while ($row = mysqli_fetch_assoc($result)) {
            $noVal   = $row['NO'];
            $nama    = htmlspecialchars($row['NAMA']);
            $email   = htmlspecialchars($row['EMAIL']);
            $website = htmlspecialchars($row['WEBSITE']);
            $comment = nl2br(htmlspecialchars($row['COMMENT']));
            $gender  = htmlspecialchars($row['GENDER']);
            $gambar  = htmlspecialchars($row['GAMBAR']);

            echo "<tr>";
            echo "<td align='center'>" . $i++ . "</td>";
            echo "<td align='center'>";
            if (!empty($gambar) && file_exists(__DIR__ . "/uploads/" . $gambar)) {
                echo "<a href='uploads/" . $gambar . "' target='_blank'><img src='uploads/" . $gambar . "' width='80' alt='preview'></a>";
            } else {
                echo "<em>Tidak ada</em>";
            }
            echo "</td>";
            echo "<td>" . $nama . "</td>";
            echo "<td>" . $email . "</td>";
            echo "<td>" . $website . "</td>";
            echo "<td>" . $comment . "</td>";
            echo "<td>" . $gender . "</td>";
            echo "<td align='center'><a href='delete.php?id=" . $noVal . "' onclick=\"return confirm('Yakin ingin menghapus data ini?');\">Delete</a></td>";
            echo "</tr>";
        }
        echo "</tbody>";
        echo "</table>";
    } else {
        echo "<p>Belum ada data tersimpan.</p>";
    }
}
?>
