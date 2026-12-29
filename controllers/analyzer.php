<?php
session_start();
if (!isset($_SESSION['id'])) {
    header('Location: login.php');
    exit();
}
require_once __DIR__.'/../models/Stock.php';
$stockModel=new Stock($conn);
$allStocks=$stockModel->getAll();
$symbol=$_GET['symbol']??($allStocks[0]['symbol']??'');
$stock=$symbol?$stockModel->findBySymbol($symbol):null;
$history=[];
$risk='No data';
$riskClass='b-mod';
$reason='No stock information available.';
if($stock) {
    $history=$stockModel->getHistory($symbol);
    $reasons=$stockModel->getRiskReason($stock);
    if($stock['health']<45||$stock['pe']>40) {
        $risk='High risk';
        $riskClass='b-high';
    }
    else if($stock['health']<70) {
        $risk='Moderate risk';
        $riskClass='b-mod';
    }
    else {
        $risk='Safe / Fundamentally Strong';
        $riskClass='b-safe';
    }
    $reason=$reasons?implode('; ',$reasons):'No predefined educational risk rule is triggered.';
}
$days=(int)($_GET['days']??7);
if(!in_array($days,[7,30])) {
    $days=7;
}
$chartLabels=[];
$chartPrices=[];
$chartVolumes=[];
if($stock) {
    $chart=$stockModel->getChartData($symbol,$days);
    $chartLabels=$chart['labels'];
    $chartPrices=$chart['prices'];
    $chartVolumes=$chart['volumes'];
}
require __DIR__.'/../views/analyzer.php';
?>