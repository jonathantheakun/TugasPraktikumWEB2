<?php
require_once __DIR__ . "/../model/database.php";

class Register
{
    public $mysqli;

    function __construct()
    {
        $this->mysqli = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
    }

    function register()
    {
        $email = $_POST['email'];
        $pass  = $_POST['password'];
        $nama  = $_POST['nama'];

        if (empty($email) || empty($pass) || empty($nama)) {
            echo "<script>alert('Data tidak boleh kosong');</script>";
            return;
        }

        $sql = "SELECT email FROM user WHERE email = ?";
        $query = $this->mysqli->prepare($sql);
        $query->bind_param("s", $email);
        $query->execute();
        $result = $query->get_result();

        if ($result->num_rows > 0) {
            echo "<script>alert('Email sudah terdaftar');</script>";
        } else {
            $pass = password_hash($pass, PASSWORD_DEFAULT);
            $sql = "INSERT INTO user (email, password, nama) VALUES (?, ?, ?)";
            $query = $this->mysqli->prepare($sql);
            $query->bind_param("sss", $email, $pass, $nama);

            if ($query->execute()) {
                echo "<script>
                alert('Register Berhasil');
                window.location.href = 'loginForm.php';
                </script>";
                exit;
            } else {
                echo "<script>alert('Register gagal');</script>";
            }
        }
    }
}
?>