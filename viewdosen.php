<?php

$con = new mysqli(hostname: "localhost", username: "root", password: "", database: "db_kampus");
if ($con->connect_error) {
    die("Connection failed: " . $con->connect_error);
}

$input = $con->escape_string($_GET['id']);

$statement = $con->prepare(query: "SELECT * FROM t_dosen WHERE idDosen=?");

$statement->bind_param(types: "i", vars: $input);

$statement->execute();

$hasil = $statement->get_result();

while ($baris = $hasil->fetch_assoc()) {
    echo (htmlspecialchars($baris['namaDosen']) . "<br>");
}

$con->close();
?>