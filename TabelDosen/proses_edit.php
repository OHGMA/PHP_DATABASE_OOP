<?php
session_start();
require_once '../database.php';
require_once 'Dosen.php';

if (isset($_POST['edit_dosen'])) {
    $database = new Database();
    $db_conn = $database->conn;
    $dosen = new Dosen($db_conn);

    $idDosen = $_POST['idDosen'];
    $namaDosen = $_POST['namaDosen'];
    $noHP = $_POST['noHP'];

    if (empty($idDosen) || empty($namaDosen) || empty($noHP)) {
        $_SESSION['message'] = "Semua field harus diisi!";
        $_SESSION['message_type'] = "error";
        header("location:edit.php?idDosen=" . urlencode($idDosen));
        exit();
    }

    if ($dosen->update($idDosen, $namaDosen, $noHP)) {
        $_SESSION['message'] = "Data dosen berhasil diperbarui.";
        $_SESSION['message_type'] = "success";
    } else {
        $_SESSION['message'] = "Gagal memperbarui data dosen.";
        $_SESSION['message_type'] = "error";
    }
    header("location:viewdosen.php");
    exit();
} else {
    header("location:viewdosen.php");
    exit();
}
?>