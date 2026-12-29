<?php
session_start();
if (!isset($_SESSION['id'])) {
    header('Location: login.php');
    exit();
}
require_once __DIR__.'/../models/Stock.php';
$stockModel=new Stock($conn);
$stocks=$stockModel->getAll();
foreach($stocks as &$s) {
    $s['change']=$s['prev_close']>0?(($s['price']-$s['prev_close'])/$s['prev_close'])*100:0;
    if($s['health']<45||$s['pe']>40) {
        $s['risk']='High risk';
        $s['riskClass']='b-high';
    }
    else if($s['health']<70) {
        $s['risk']='Moderate';
        $s['riskClass']='b-mod';
    }
    else {
        $s['risk']='Low risk';
        $s['riskClass']='b-safe';
    }
}
unset($s);
require __DIR__.'/../views/market-watch.php';
?>