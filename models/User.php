<?php
require_once __DIR__ . "/db.php";
class User {
    private $conn;
    public function __construct($conn) {
        $this->conn = $conn;
    }
    public function findByEmail($email) {
        $email = mysqli_real_escape_string($this->conn, strtolower(trim($email)));
        $result = mysqli_query($this->conn, "SELECT * FROM users WHERE email='$email'");
        return mysqli_fetch_assoc($result);
    }
    public function create($name, $gender, $phone, $email, $password) {
        $name = mysqli_real_escape_string($this->conn, trim($name));
        $gender = mysqli_real_escape_string($this->conn, $gender);
        $phone = mysqli_real_escape_string($this->conn, trim($phone));
        $email = mysqli_real_escape_string($this->conn, strtolower(trim($email)));
        $hash = password_hash($password, PASSWORD_DEFAULT);
        $hash = mysqli_real_escape_string($this->conn, $hash);
        return mysqli_query($this->conn, "INSERT INTO users (name,gender,phone,email,password_hash) VALUES ('$name','$gender','$phone','$email','$hash')");
    }
    public function findById($id) {
        $id = (int)$id;
        $result = mysqli_query($this->conn, "SELECT * FROM users WHERE id=$id");
        return mysqli_fetch_assoc($result);
    }
}
?>
