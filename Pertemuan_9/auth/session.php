<?php
require_once __DIR__ . "/../model/database.php";

class Session
{
    public $mysqli;
    public $login_user;
    private $base;

    function __construct()
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        $this->base = basename(dirname(__DIR__));
        $this->mysqli = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);

        $this->check_session();
        $this->logout();
    }

    function check_session()
    {
        if (!isset($_SESSION['email'])) {
            header("Location: /{$this->base}/auth/loginForm.php");
            exit;
        }

        $email_check = $_SESSION['email'];
        $sql = "SELECT nama FROM user WHERE email = ?";
        $query = $this->mysqli->prepare($sql);
        $query->bind_param("s", $email_check);
        $query->execute();
        $result = $query->get_result();
        $row = $result->fetch_assoc();

        if (!$row) {
            session_destroy();
            header("Location: /{$this->base}/auth/loginForm.php");
            exit;
        }

        $this->login_user = $row['nama'];
    }

    function logout()
    {
        if (isset($_POST['logout'])) {
            $_SESSION = [];
            session_destroy();
            header("Location: /{$this->base}/auth/loginForm.php");
            exit;
        }
    }
}
?>