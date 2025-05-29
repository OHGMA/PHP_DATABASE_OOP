<?php

class Dosen
{
    private $conn;

    public function __construct($db)
    {
        $this->conn = $db;
    }

    public function read($keyword = "")
    {
        $query = "SELECT idDosen, namaDosen, noHP FROM t_dosen";
        if (!empty($keyword)) {
            $query .= " WHERE namaDosen LIKE ?";
        }
        $query .= " ORDER BY idDosen ASC";

        $stmt = $this->conn->prepare($query);

        if (!empty($keyword)) {
            $safe_keyword = "%" . $keyword . "%";
            $stmt->bind_param("s", $safe_keyword);
        }

        $stmt->execute();
        return $stmt->get_result();
    }

    public function readOne($id)
    {
        $query = "SELECT idDosen, namaDosen, noHP FROM t_dosen WHERE idDosen = ? LIMIT 1";
        $stmt = $this->conn->prepare($query);
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $result = $stmt->get_result();
        return $result->fetch_assoc();
    }

    public function create($nama, $noHP)
    {
        $query = "INSERT INTO t_dosen (namaDosen, noHP) VALUES (?, ?)";
        $stmt = $this->conn->prepare($query);
        $stmt->bind_param("ss", $nama, $noHP);
        return $stmt->execute();
    }

    public function update($id, $nama, $noHP)
    {
        $query = "UPDATE t_dosen SET namaDosen = ?, noHP = ? WHERE idDosen = ?";
        $stmt = $this->conn->prepare($query);
        $stmt->bind_param("ssi", $nama, $noHP, $id);
        return $stmt->execute();
    }

    public function delete($id)
    {
        $query = "DELETE FROM t_dosen WHERE idDosen = ?";
        $stmt = $this->conn->prepare($query);
        $stmt->bind_param("i", $id);
        $stmt->execute();
        return $stmt->affected_rows;
    }
}
?>