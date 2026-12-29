<?php
session_start();
if (!isset($_SESSION['id'])) {
    header('Location: login.php');
    exit();
}
require_once __DIR__.'/../models/Stock.php';
require_once __DIR__.'/../models/User.php';
$stockModel=new Stock($conn);
$userModel=new User($conn);
$stocks=$stockModel->getAll();
$user=$userModel->findById($_SESSION['id']);
$highRisk=0;
$gainers=[];
$losers=[];
foreach($stocks as $s) {
    $change=$s['prev_close']>0?(($s['price']-$s['prev_close'])/$s['prev_close'])*100:0;
    if($s['health']<45 || $s['pe']>40)$highRisk++;
    $s['change']=$change;
    if($change>0)$gainers[]=$s;
    if($change<0)$losers[]=$s;
}
usort($gainers,function($a,$b){return $b['change']<=>$a['change'];});
usort($losers,function($a,$b){return $a['change']<=>$b['change'];});
$gainers=array_slice($gainers,0,5);
$losers=array_slice($losers,0,5);
$activeStocks=$stocks;
usort($activeStocks,function($a,$b){return $b['volume']<=>$a['volume'];});
$activeStocks=array_slice($activeStocks,0,5);
require __DIR__.'/../views/overview.php';
?>