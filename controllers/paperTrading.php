<?php
session_start();
if (!isset($_SESSION['id'])) {
    header('Location: login.php');
    exit();
}
require_once __DIR__.'/../models/Stock.php';
require_once __DIR__.'/../models/Portfolio.php';
$stockModel=new Stock($conn);
$portfolioModel=new Portfolio($conn);
$stocks=$stockModel->getAll();
$message='';
if($_SERVER['REQUEST_METHOD']=='POST') {
    $action=$_POST['action']??'';
    $symbol=$_POST['symbol']??'';
    $quantity=$_POST['quantity']??0;
    if(in_array($action,['BUY','SELL'])) {
        $message=$portfolioModel->trade($_SESSION['id'],$symbol,$action,(int)$quantity);
        if($message==='') {
            $message='Trade completed successfully.';
        }
    }
    else $message='Invalid action.';
}
require __DIR__.'/../views/paper-trading.php';
?>