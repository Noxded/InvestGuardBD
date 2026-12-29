<!DOCTYPE html>
<html>
<head>
<title>My Portfolio</title>
<link rel="stylesheet" href="../assets/style.css">
</head>
<body>
<?php $active='portfolio';
include __DIR__.'/sidebar.php';
?>
<div class="note">Fictional paper-trading portfolio for education only. Not investment advice.</div>
<h1>My Portfolio</h1>
<div class="card-row">
<div class="card">
<div class="muted">Available virtual cash</div>
<div class="big">BDT <?= number_format($user['cash'],2) ?>
</div>
</div>
<div class="card">
<div class="muted">Total investment</div>
<div class="big">BDT <?= number_format($invested,2) ?>
</div>
</div>
<div class="card">
<div class="muted">Portfolio value</div>
<div class="big">BDT <?= number_format($marketValue,2) ?>
</div>
</div>
<div class="card">
<div class="muted">Profit / loss</div>
<div class="big <?= $profit>=0?'green':'red' ?>">
<?= $profit>=0?'+':'' ?>
<?= number_format($profit,2) ?>
</div>
</div>
</div>
<div class="card">
<h3>Holdings</h3>
<table>
<tr>
<th>Company / Symbol</th>
<th>Qty</th>
<th>Avg price</th>
<th>Market price</th>
<th>Invested</th>
<th>Current value</th>
<th>P/L</th>
</tr>
<?php foreach($holdings as $h): $cost=$h['quantity']*$h['avg_price'];
$value=$h['quantity']*$h['price'];
?>
<tr>
<td>
<?= htmlspecialchars($h['name'].' / '.$h['symbol']) ?>
</td>
<td>
<?= (int)$h['quantity'] ?>
</td>
<td>
<?= number_format($h['avg_price'],2) ?>
</td>
<td>
<?= number_format($h['price'],2) ?>
</td>
<td>
<?= number_format($cost,2) ?>
</td>
<td>
<?= number_format($value,2) ?>
</td>
<td>
<?= number_format($value-$cost,2) ?>
</td>
</tr>
<?php endforeach;
?>
</table>
<?php if(!$holdings): ?>
<p class="muted">No holdings yet. Open Paper Trading to buy your first stock.</p>
<?php endif;
?>
</div>
<div class="card">
<h3>Transaction history</h3>
<table>
<tr>
<th>Type</th>
<th>Company</th>
<th>Qty</th>
<th>Price</th>
<th>Total</th>
<th>Date & time</th>
</tr>
<?php foreach($transactions as $t): ?>
<tr>
<td>
<?= htmlspecialchars($t['type']) ?>
</td>
<td>
<?= htmlspecialchars($t['name']) ?>
</td>
<td>
<?= (int)$t['quantity'] ?>
</td>
<td>
<?= number_format($t['price'],2) ?>
</td>
<td>
<?= number_format($t['total'],2) ?>
</td>
<td>
<?= htmlspecialchars($t['created_at']) ?>
</td>
</tr>
<?php endforeach;
?>
</table>
<?php if(!$transactions): ?>
<p class="muted">No transactions yet.</p>
<?php endif;
?>
</div>
</body>
</html>