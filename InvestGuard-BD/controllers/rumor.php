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
    $reasons=$stockModel->getRiskReason($s);
    $s['reason']=$reasons?implode('; ',$reasons):'No predefined risk rule triggered';
    if($s['health']<45||$s['pe']>40) {
        $s['risk']='High Risk: Review required';
        $s['riskClass']='b-high';
    }
    else if($s['health']<70) {
        $s['risk']='Moderate Risk';
        $s['riskClass']='b-mod';
    }
    else {
        $s['risk']='Safe / Fundamentally Strong';
        $s['riskClass']='b-safe';
    }
}
unset($s);
require __DIR__.'/../views/rumor.php';
?>