<?php
if (isset($_GET['name'])) {
    echo 'Selamat Datang ' . htmlspecialchars($_GET['name']);
} else {
    echo 'Selamat Datang';
}
?>

