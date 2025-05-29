<?php
session_start();
include_once '../database.php';
include_once 'Dosen.php';

$database = new Database();
$db_conn = $database->conn;
$dosen = new Dosen($db_conn);

$keyword = isset($_GET['keyword_nama_dosen']) ? $_GET['keyword_nama_dosen'] : '';
$result = $dosen->read($keyword);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Dosen (OOP)</title>
    <link rel="stylesheet" href="../style.css">
</head>
<body>
    <div class="container">
        <h1>Tabel Dosen</h1>
        <a href="../index.html" class="btn">Home</a>
        <a href="tambah.php" class="btn">Input Data Dosen</a>
        <br><br>

        <?php
        if (isset($_SESSION['message'])) {
            echo "<div class='message " . htmlspecialchars($_SESSION['message_type']) . "'>" . htmlspecialchars($_SESSION['message']) . "</div>";
            unset($_SESSION['message']);
            unset($_SESSION['message_type']);
        }
        ?>

        <form action="viewdosen.php" method="get" class="search-form">
            <input type="search" name="keyword_nama_dosen" placeholder="Cari Nama Dosen..." 
                   value="<?php echo htmlspecialchars($keyword); ?>">
            <input type="submit" value="Cari">
        </form>

        <table>
            <tr>
                <th>ID</th>
                <th>Nama Dosen</th>
                <th>No HP</th>
                <th>Pilihan</th>
            </tr>
            <?php
            if ($result->num_rows > 0) {
                while ($data = $result->fetch_assoc()) {
                    echo "<tr>";
                    echo "<td>" . htmlspecialchars($data['idDosen']) . "</td>";
                    echo "<td>" . htmlspecialchars($data['namaDosen']) . "</td>";
                    echo "<td>" . htmlspecialchars($data['noHP']) . "</td>";
                    echo "<td class='action-links'>";
                    echo "<a href='edit.php?idDosen=" . $data['idDosen'] . "' class='btn-edit'>Edit</a> | ";
                    echo "<a href='hapus.php?idDosen=" . $data['idDosen'] . "' 
                          onclick=\"return confirm('Anda yakin akan menghapus data ini?')\" class='btn-delete'>Hapus</a>";
                    echo "</td>";
                    echo "</tr>";
                }
            } else {
                echo "<tr><td colspan='4' style='text-align:center;'>Data tidak ditemukan.</td></tr>";
            }
            ?>
        </table>
    </div>
</body>
</html>