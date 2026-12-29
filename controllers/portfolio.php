<?php
session_start();
if (!isset($_SESSION['id'])) {
    header('Location: login.php');
    exit();
}
require_once __DIR__.'/../models/Portfolio.php';
require_once __DIR__.'/../models/User.php';
$portfolioModel=new Portfolio($conn);
$userModel=new User($conn);
$user=$userModel->findById($_SESSION['id']);
$holdings=$portfolioModel->getHoldings($_SESSION['id']);
$transactions=$portfolioModel->getTransactions($_SESSION['id']);
$invested=0;
$marketValue=0;
foreach($holdings as $h) {
    $invested+=$h['quantity']*$h['avg_price'];
    $marketValue+=$h['quantity']*$h['price'];
}
$profit=$marketValue-$invested;
require __DIR__.'/../views/portfolio.php';
?>