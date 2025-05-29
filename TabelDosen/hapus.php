<?php
session_start();
require_once '../database.php';
require_once 'Dosen.php';

if (isset($_GET['idDosen'])) {
    $database = new Database();
    $db_conn = $database->conn;
    $dosen = new Dosen($db_conn);

    $idDosen = $_GET['idDosen'];

    if ($dosen->delete($idDosen) > 0) {
        $_SESSION['message'] = "Data dosen berhasil dihapus.";
        $_SESSION['message_type'] = "success";
    } else {
        $_SESSION['message'] = "Gagal menghapus data atau data tidak ditemukan.";
        $_SESSION['message_type'] = "error";
    }
} else {
    $_SESSION['message'] = "Permintaan tidak valid, ID Dosen tidak ditemukan.";
    $_SESSION['message_type'] = "error";
}

header("location:viewdosen.php");
exit();
?>