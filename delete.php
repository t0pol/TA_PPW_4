<?php
session_start();

$id = $_GET['id'] ?? null;

if ($id !== null && isset($_SESSION['contacts'][$id])) {
    unset($_SESSION['contacts'][$id]);
    $_SESSION['contacts'] = array_values($_SESSION['contacts']); // reset index array
}

header("Location: index.php");
exit();
