<?php
session_start();
require_once '../Database.php';
require_once 'Dosen.php';

$data = null;
if (isset($_GET['idDosen'])) {
    $database = new Database();
    $db_conn = $database->conn;
    $dosen = new Dosen($db_conn);
    $data = $dosen->readOne($_GET['idDosen']);
}

if (!$data) {
    $_SESSION['message'] = "Data dosen tidak ditemukan.";
    $_SESSION['message_type'] = "error";
    header("location:view_dosen.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Data Dosen</title>
    <link rel="stylesheet" href="../style.css">
</head>
<body>
    <div class="container">
        <h1>Edit Data Dosen</h1>
        <a href="viewdosen.php" class="btn">Kembali ke Data Dosen</a>
        <br><br>
        <form action="proses_edit.php" method="post">
            <fieldset>
                <legend>Form Edit Data Dosen</legend>
                <input type="hidden" name="idDosen" value="<?php echo htmlspecialchars($data['idDosen']); ?>">
                <p>
                    <label for="idDosenDisabled">ID Dosen:</label>
                    <input type="text" id="idDosenDisabled" value="<?php echo htmlspecialchars($data['idDosen']); ?>" disabled>
                </p>
                <p>
                    <label for="namaDosen">Nama Dosen:</label>
                    <input type="text" name="namaDosen" id="namaDosen" value="<?php echo htmlspecialchars($data['namaDosen']); ?>" required>
                </p>
                <p>
                    <label for="noHP">No HP:</label>
                    <input type="text" name="noHP" id="noHP" value="<?php echo htmlspecialchars($data['noHP']); ?>" required>
                </p>
                <p>
                    <input type="submit" name="edit_dosen" value="Update Data">
                </p>
            </fieldset>
        </form>
    </div>
</body>
</html>