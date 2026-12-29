
<?php
session_start();
require_once __DIR__ . '/../models/User.php';
$userModel = new User($conn);
$email = '';
$error = '';
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = strtolower(trim($_POST['email']));
    $password = $_POST['password'];
    if (empty($email)) {
        $error = 'Enter Email';
    }
    else if (empty($password)) {
        $error = 'Enter Password';
    }
    else {
        $user = $userModel->findByEmail($email);
        if ($user && password_verify($password, $user['password_hash'])) {
            session_regenerate_id(true);
            $_SESSION['id'] = $user['id'];
            $_SESSION['name'] = $user['name'];
            // Create Cookie
            $name = $user['name'];
            setcookie("username", $name, time() + 60);
            header('Location: dashboard.php');
            exit();
        }
        else {
            $error = 'Invalid Email or Password';
        }
    }
}
// Check Cookie
if (isset($_COOKIE["username"])) {
    $welcome = "Welcome " . $_COOKIE["username"];
}
else {
    $welcome = "No cookie found.";
}
require __DIR__ . '/../views/login.php';
?>
