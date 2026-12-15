<?php
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'perpus');

class Database {
    private $mysqli;
    private $query = "";
    private $tableName = "";

    public function __construct() {
        $this->mysqli = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
        if ($this->mysqli->connect_error) {
            die("Koneksi gagal: " . $this->mysqli->connect_error);
        }
    }

    public function table($table) {
        $this->tableName = $table;
        $this->query = "SELECT * FROM " . $table;
        return $this;
    }

    public function where($conditions) {
        $this->query .= " WHERE ";
        $conds = [];
        foreach ($conditions as $key => $val) {
            $conds[] = "$key = '$val'";
        }
        $this->query .= implode(" AND ", $conds);
        return $this;
    }

    public function get() {
        $result = $this->mysqli->query($this->query);
        $rows = [];
        while ($row = $result->fetch_assoc()) {
            $rows[] = $row;
        }
        return $rows;
    }

    public function insert($data) {
        $columns = implode(", ", array_keys($data));
        $values = "'" . implode("', '", array_values($data)) . "'";
        $this->query = "INSERT INTO " . $this->tableName . " ($columns) VALUES ($values)";
        return $this->mysqli->query($this->query);
    }

    public function update($data) {
        $set = [];
        foreach ($data as $key => $val) {
            $set[] = "$key = '$val'";
        }
        $setStr = implode(", ", $set);
        $this->query = str_replace("SELECT * FROM " . $this->tableName, "UPDATE " . $this->tableName, $this->query);
        $this->query .= " SET " . $setStr;
        return $this->mysqli->query($this->query);
    }

    public function delete() {
        $this->query = str_replace("SELECT * FROM " . $this->tableName, "DELETE FROM " . $this->tableName, $this->query);
        return $this->mysqli->query($this->query);
    }
}
?>