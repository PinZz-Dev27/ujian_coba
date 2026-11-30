<?php
// form_validation.php - Form Validasi Pendaftaran Lomba Membuat Game
require_once __DIR__ . '/conn.php';
require_once __DIR__ . '/apload.php';
require_once __DIR__ . '/insert.php';

// Inisialisasi variabel error dan input
$nameErr = $emailErr = $genderErr = $websiteErr = $imageErr = "";
$name = $email = $gender = $comment = $website = "";
$submitted_name = $submitted_email = $submitted_website = $submitted_comment = $submitted_gender = "";

function test_input($data) {
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data);
    return $data;
}

if (isset($_SERVER["REQUEST_METHOD"]) && $_SERVER["REQUEST_METHOD"] == "POST") {
    $isValid = true;

    // 1. Validasi Name
    if (empty($_POST["name"])) {
        $nameErr = "Name is required";
        $isValid = false;
    } else {
        $name = test_input($_POST["name"]);
        // Cek hanya huruf dan spasi
        if (!preg_match("/^[a-zA-Z-' ]*$/", $name)) {
            $nameErr = "Only letters and white space allowed";
            $isValid = false;
        }
    }

    // 2. Validasi E-mail
    if (empty($_POST["email"])) {
        $emailErr = "Email is required";
        $isValid = false;
    } else {
        $email = test_input($_POST["email"]);
        // Cek format email
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $emailErr = "Invalid email format";
            $isValid = false;
        }
    }

    // 3. Validasi Website (opsional)
    if (empty($_POST["website"])) {
        $website = "";
    } else {
        $website = test_input($_POST["website"]);
        // Cek sintaks URL
        if (!preg_match("/\b(?:(?:https?|ftp):\/\/|www\.)[-a-z0-9+&@#\/%?=~_|!:,.;]*[-a-z0-9+&@#\/%=~_|]/i", $website)) {
            $websiteErr = "Invalid URL";
            $isValid = false;
        }
    }

    // 4. Comment (opsional)
    if (empty($_POST["comment"])) {
        $comment = "";
    } else {
        $comment = test_input($_POST["comment"]);
    }

    // 5. Validasi Gender
    if (empty($_POST["gender"])) {
        $genderErr = "Gender is required";
        $isValid = false;
    } else {
        $gender = test_input($_POST["gender"]);
    }

    // 6. Validasi Upload Gambar
    if (!isset($_FILES['fileToUpload']) || $_FILES['fileToUpload']['error'] == UPLOAD_ERR_NO_FILE) {
        $imageErr = "Gambar wajib diunggah";
        $isValid = false;
    }

    // Jika semua validasi berhasil, simpan file & simpan ke database
    if ($isValid) {
        $uploadResult = upload_gambar('fileToUpload');
        if ($uploadResult['status']) {
            $gambarName = $uploadResult['fileName'];

            // Simpan ke tabel sija2 pada database datadepin
            $save = insert_data($link, $name, $email, $website, $comment, $gender, $gambarName);
            if ($save) {
                $submitted_name    = $name;
                $submitted_email   = $email;
                $submitted_website = $website;
                $submitted_comment = $comment;
                $submitted_gender  = $gender;

                // Reset form fields
                $name = $email = $website = $comment = $gender = "";
            } else {
                $imageErr = "Gagal menyimpan ke database: " . mysqli_error($link);
            }
        } else {
            $imageErr = $uploadResult['message'];
        }
    }
}
?>
<!DOCTYPE HTML>  
<html>
<head>
<title>Pendaftaran Lomba Membuat Game</title>
<style>
.error {color: #FF0000;}
</style>
</head>
<body>  

<h2>Pendaftaran Lomba Membuat Game</h2>
<p><span class="error">* required field</span></p>

<form method="post" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]);?>" enctype="multipart/form-data">  
  Name: <input type="text" name="name" value="<?php echo $name;?>">
  <span class="error">* <?php echo $nameErr;?></span>
  <br><br>
  E-mail: <input type="text" name="email" value="<?php echo $email;?>">
  <span class="error">* <?php echo $emailErr;?></span>
  <br><br>
  Website: <input type="text" name="website" value="<?php echo $website;?>">
  <span class="error"><?php echo $websiteErr;?></span>
  <br><br>
  Comment: <textarea name="comment" rows="5" cols="40"><?php echo $comment;?></textarea>
  <br><br>
  Gender:
  <input type="radio" name="gender" <?php if (isset($gender) && $gender=="Female") echo "checked";?> value="Female">Female
  <input type="radio" name="gender" <?php if (isset($gender) && $gender=="Male") echo "checked";?> value="Male">Male
  <span class="error">* <?php echo $genderErr;?></span>
  <br><br>
  Select image to upload: 
  <input type="file" name="fileToUpload" id="fileToUpload">
  <span class="error"><?php echo $imageErr;?></span>
  <br><br>
  <input type="submit" name="submit" value="Submit">  
</form>

<h2>Your Input:</h2>
<?php
if (!empty($submitted_name)) {
    echo $submitted_name . "<br>";
    echo $submitted_email . "<br>";
    echo $submitted_website . "<br>";
    echo $submitted_comment . "<br>";
    echo $submitted_gender . "<br><br>";
}

// Menampilkan data tabel database dari file select.php
include __DIR__ . '/select.php';
?>

</body>
</html>
