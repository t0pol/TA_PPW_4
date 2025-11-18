<?php
include "session_check.php";

$errors = [];
$nama = $telepon = $email = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    if (empty($_POST['nama'])) {
        $errors[] = "Nama wajib diisi.";
    } else {
        $nama = trim($_POST['nama']);
    }

    if (empty($_POST['telepon'])) {
        $errors[] = "Telepon wajib diisi.";
    } else {
        $telepon = trim($_POST['telepon']);
        if (!preg_match("/^[0-9]+$/", $telepon)) {
            $errors[] = "Telepon harus angka.";
        }
    }

    if (empty($_POST['email'])) {
        $errors[] = "Email wajib diisi.";
    } else {
        $email = trim($_POST['email']);
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors[] = "Format email tidak valid.";
        }
    }

    if (empty($errors)) {
        $_SESSION['contacts'][] = [
            "nama" => $nama,
            "telepon" => $telepon,
            "email" => $email
        ];

        header("Location: kontak.php");
        exit();
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Kontak</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<h2>Tambah Kontak</h2>

<a href="kontak.php">⬅ Kembali</a>
<br><br>

<?php if ($errors): ?>
<div class="error">
    <ul>
    <?php foreach ($errors as $e): ?>
        <li><?= $e ?></li>
    <?php endforeach; ?>
    </ul>
</div>
<?php endif; ?>

<form method="POST">
    Nama:<br>
    <input type="text" name="nama" value="<?= $nama ?>"><br><br>

    Telepon:<br>
    <input type="text" name="telepon" value="<?= $telepon ?>"><br><br>

    Email:<br>
    <input type="text" name="email" value="<?= $email ?>"><br><br>

    <button type="submit">Simpan</button>
</form>

</body>
</html>
