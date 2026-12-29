<?php
session_start();
require_once __DIR__ . '/../models/User.php';
$userModel = new User($conn);
$error='';
if ($_SERVER['REQUEST_METHOD']=='POST') {
    $name=trim($_POST['name']);
    $gender=$_POST['gender'];
    $phone=trim($_POST['phone']);
    $email=strtolower(trim($_POST['email']));
    $password=$_POST['password'];
    $confirm=$_POST['confirm'];
    if ($password !== $confirm) $error='Password and confirm password do not match.';
    else if (strlen($password)<6) $error='Password must be at least 6 characters.';
    else if ($userModel->findByEmail($email)) $error='This email is already registered.';
    else if ($userModel->create($name,$gender,$phone,$email,$password)) {
        header('Location: login.php?registered=1');
        exit();
    }
    else $error='Registration failed. Please try again.';
}
require __DIR__ . '/../views/register.php';
?>