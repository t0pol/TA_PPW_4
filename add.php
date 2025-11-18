<?php
session_start();

$errors = [];
$nama = $telepon = $email = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Validasi Nama
    if (empty($_POST['nama'])) {
        $errors[] = "Nama wajib diisi";
    } else {
        $nama = trim($_POST['nama']);
    }

    // Validasi Telepon
    if (empty($_POST['telepon'])) {
        $errors[] = "Telepon wajib diisi";
    } else {
        $telepon = trim($_POST['telepon']);
        if (!preg_match("/^[0-9]+$/", $telepon)) {
            $errors[] = "Telepon hanya boleh angka";
        }
    }

    // Validasi Email
    if (empty($_POST['email'])) {
        $errors[] = "Email wajib diisi";
    } else {
        $email = trim($_POST['email']);
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors[] = "Format email tidak valid";
        }
    }

    if (empty($errors)) {
        $_SESSION['contacts'][] = [
            "nama" => $nama,
            "telepon" => $telepon,
            "email" => $email
        ];

        header("Location: index.php");
        exit();
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Kontak</title>
</head>
<body>
    <h1>Tambah Kontak</h1>

    <a href="index.php">⬅ Kembali</a>
    <br><br>

    <?php if (!empty($errors)): ?>
        <div style="color:red">
            <ul>
                <?php foreach ($errors as $e): ?>
                    <li><?= $e ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <form action="" method="POST">
        Nama:<br>
        <input type="text" name="nama" value="<?= htmlspecialchars($nama) ?>"><br><br>

        Telepon:<br>
        <input type="text" name="telepon" value="<?= htmlspecialchars($telepon) ?>"><br><br>

        Email:<br>
        <input type="text" name="email" value="<?= htmlspecialchars($email) ?>"><br><br>

        <input type="submit" value="Simpan Kontak">
    </form>
</body>
</html>
