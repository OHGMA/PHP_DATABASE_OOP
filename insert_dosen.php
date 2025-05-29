<?php

require 'koneksi.php';

$sql = "INSERT INTO t_dosen (idDosen, namaDosen, noHP) VALUES (10, 'Rahmat Dwi Prasetya', 'rahmat@example.com')";

if ($con->query($sql) === TRUE) {
    echo "Record baru berhasil ditambahkan";
} else {
    echo "Error: " . $sql . "<br>" . $con->error;
}

$con->close();
?>