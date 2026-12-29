<?php
session_start();
if (!isset($_SESSION['id'])) {
    header('Location: login.php');
    exit();
}
require_once __DIR__.'/../models/Stock.php';
$stockModel=new Stock($conn);
$search=$_GET['search']??'';
$selectedSector=$_GET['sector']??'';
$maxPe=$_GET['max_pe']??'';
$minEps=$_GET['min_eps']??'';
$minHealth=$_GET['min_health']??'';
$risk=$_GET['risk']??'';
$sort=$_GET['sort']??'symbol';
$stocks=$stockModel->search($search,$selectedSector,$maxPe,$minEps,$minHealth,$risk,$sort);
$all=$stockModel->getAll();
$sectors=[];
foreach($all as $s) {
    if(!in_array($s['sector'],$sectors))$sectors[]=$s['sector'];
}
sort($sectors);
foreach($stocks as &$s) {
    if($s['health']<45||$s['pe']>40) {
        $s['risk']='High risk';
        $s['riskClass']='b-high';
    }
    else if($s['health']<70) {
        $s['risk']='Moderate';
        $s['riskClass']='b-mod';
    }
    else {
        $s['risk']='Safe';
        $s['riskClass']='b-safe';
    }
}
unset($s);
require __DIR__.'/../views/screener.php';
?>