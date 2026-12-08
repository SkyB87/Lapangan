<?php
session_start();
if (!isset($_SESSION['username'])) {
    header("Location: login.php?msg=Silakan login terlebih dahulu.");
    exit();
}
?>