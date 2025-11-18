<?php
include "session_check.php";

$id = $_GET['id'] ?? null;

if ($id !== null && isset($_SESSION['contacts'][$id])) {
    unset($_SESSION['contacts'][$id]);
    $_SESSION['contacts'] = array_values($_SESSION['contacts']);
}

header("Location: kontak.php");
exit();
