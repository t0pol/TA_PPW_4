<?php
session_start();

$err = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $user = $_POST['username'];
    $pass = $_POST['password'];

    if ($user === "admin" && $pass === "123456") {

        $_SESSION['logged_in'] = true;

        // Jika belum ada kontak, buat array kosong
        if (!isset($_SESSION['contacts'])) {
            $_SESSION['contacts'] = [];
        }

        header("Location: kontak.php");
        exit();
    } else {
        $err = "Username atau password salah!";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Login</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<h2>Login Sistem Kontak</h2>

<?php if ($err): ?>
<p class="error"><?= $err ?></p>
<?php endif; ?>

<form method="POST">
    Username:<br>
    <input type="text" name="username" required><br><br>

    Password:<br>
    <input type="password" name="password" required><br><br>

    <button type="submit">Login</button>
</form>

</body>
</html>
