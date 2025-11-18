<?php
include "session_check.php";
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Daftar Kontak</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<h1>Daftar Kontak</h1>

<a href="tambah.php">➕ Tambah Kontak</a> |
<a href="logout.php">Logout</a>

<br><br>

<?php if (empty($_SESSION['contacts'])): ?>
    <p>Tidak ada kontak.</p>
<?php else: ?>
    <table border="1" cellpadding="10">
        <tr>
            <th>Nama</th>
            <th>Telepon</th>
            <th>Email</th>
            <th>Aksi</th>
        </tr>

        <?php foreach ($_SESSION['contacts'] as $id => $c): ?>
        <tr>
            <td><?= htmlspecialchars($c['nama']) ?></td>
            <td><?= htmlspecialchars($c['telepon']) ?></td>
            <td><?= htmlspecialchars($c['email']) ?></td>
            <td>
                <a href="edit.php?id=<?= $id ?>">Edit</a> |
                <a href="hapus.php?id=<?= $id ?>" onclick="return confirm('Hapus kontak?')">Hapus</a>
            </td>
        </tr>
        <?php endforeach; ?>
    </table>
<?php endif; ?>

</body>
</html>
