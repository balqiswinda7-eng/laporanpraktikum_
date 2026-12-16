
<?php
session_start();

if (!isset($_SESSION['petugas'])) {
    header('Location: login.php');
    exit;
}
