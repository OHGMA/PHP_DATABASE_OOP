<?php
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Input Data Dosen</title>
    <link rel="stylesheet" href="../style.css">
</head>
<body>
    <div class="container">
        <h1>Input Data Dosen</h1>
        <a href="viewdosen.php" class="btn">Kembali ke Data Dosen</a>
        <br><br>
        <form action="proses_tambah.php" method="post">
            <fieldset>
                <legend>Form Input Data Dosen</legend>
                <p>
                    <label for="namaDosen">Nama Dosen: </label>
                    <input type="text" name="namaDosen" id="namaDosen" required>
                </p>
                <p>
                    <label for="noHP">No HP: </label>
                    <input type="text" name="noHP" id="noHP" placeholder="Contoh: 081222333444" required>
                </p>
                <p>
                    <input type="submit" name="input_dosen" value="Simpan">
                </p>
            </fieldset>
        </form>
    </div>
</body>
</html>