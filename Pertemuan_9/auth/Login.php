<?php
require_once __DIR__ . "/../model/database.php";

class Login
{
    public $mysqli;

    function __construct()
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        $this->mysqli = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
        $this->check_login();
    }

    function check_login()
    {
        if (isset($_POST['login'])) {
            $email = $_POST['email'];
            $pass  = $_POST['password'];

            if (empty($email) || empty($pass)) {
                echo "<script>alert('Email atau password tidak boleh kosong');</script>";
                return;
            }

            $sql = "SELECT email, password FROM user WHERE email = ?";
            $query = $this->mysqli->prepare($sql);
            $query->bind_param("s", $email);
            $query->execute();
            $result = $query->get_result();

            if ($result->num_rows == 1) {
                $row = $result->fetch_assoc();

                if (password_verify($pass, $row['password'])) {
                    session_regenerate_id(true);
                    $_SESSION['email'] = $email;

                    echo "<script>
                        alert('Login Berhasil');
                        window.location.href = '../index.php';
                        </script>";
                    exit;
                } else {
                    echo "<script>alert('Email atau password salah');</script>";
                }
            } else {
                echo "<script>alert('Email tidak terdaftar');</script>";
            }
        }
    }
}
?>