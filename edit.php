<?php
include "session_check.php";

$id = $_GET['id'];

if (!isset($_SESSION['contacts'][$id])) {
    die("Kontak tidak ditemukan.");
}

$contact = $_SESSION['contacts'][$id];
$nama = $contact['nama'];
$telepon = $contact['telepon'];
$email = $contact['email'];

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama = trim($_POST['nama']);
    $telepon = trim($_POST['telepon']);
    $email = trim($_POST['email']);

    if (empty($nama)) $errors[] = "Nama wajib diisi.";
    if (empty($telepon) || !preg_match("/^[0-9]+$/", $telepon)) $errors[] = "Telepon tidak valid.";
    if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = "Email tidak valid.";

    if (empty($errors)) {
        $_SESSION['contacts'][$id] = [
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
    <title>Edit Kontak</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<h2>Edit Kontak</h2>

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

    <button type="submit">Update</button>
</form>

</body>
</html>
