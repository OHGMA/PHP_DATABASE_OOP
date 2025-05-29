<?php
session_start();
require_once '../database.php';
require_once 'Dosen.php';

if (isset($_POST['input_dosen'])) {
    $database = new Database();
    $db_conn = $database->conn;
    $dosen = new Dosen($db_conn);

    $namaDosen = $_POST['namaDosen'];
    $noHP = $_POST['noHP'];

    if (empty($namaDosen) || empty($noHP)) {
        $_SESSION['message'] = "Semua field harus diisi!";
        $_SESSION['message_type'] = "error";
        header("location:tambah.php");
        exit();
    }

    if ($dosen->create($namaDosen, $noHP)) {
        $_SESSION['message'] = "Data dosen berhasil ditambahkan.";
        $_SESSION['message_type'] = "success";
    } else {
        $_SESSION['message'] = "Gagal menambahkan data dosen.";
        $_SESSION['message_type'] = "error";
    }
    header("location:viewdosen.php");
    exit();
} else {
    header("location:viewdosen.php");
    exit();
}
?>