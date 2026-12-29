<?php
session_start();
if (!isset($_SESSION['id'])) {
    header('Location: login.php');
    exit();
}
$message='';
$result=null;
if($_SERVER['REQUEST_METHOD']=='POST') {
    $income=max(0,(float)$_POST['income']);
    $investment=max(0,(float)$_POST['investment']);
    $taxBefore=max(0,(float)$_POST['tax_before']);
    $rate=max(0,min(100,(float)$_POST['rate']));
    $maxPct=max(0,min(100,(float)$_POST['max_pct']));
    $cap=max(0,(float)$_POST['cap']);
    $eligible=min($investment,$income*$maxPct/100,$cap);
    $rebate=min($taxBefore,$eligible*$rate/100);
    $result=['eligible'=>$eligible,'rebate'=>$rebate,'after'=>$taxBefore-$rebate];
}
require __DIR__.'/../views/tax.php';
?>