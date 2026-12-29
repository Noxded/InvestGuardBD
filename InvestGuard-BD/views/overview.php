<!DOCTYPE html>
<html>
<head>
<title>InvestGuard BD - Overview</title>
<link rel="stylesheet" href="../assets/style.css">
</head>
<body>
<?php $active='overview';
include __DIR__.'/sidebar.php';
?>
<div class="note">Database-driven stock information for educational use. Not real-time DSE data and not investment advice.</div>
<h1>Market Overview</h1>
<div class="card-row">
<div class="card">
<div class="muted">Listed companies</div>
<div class="big">
<?= count($stocks) ?>
</div>
</div>
<div class="card">
<div class="muted">High-risk stocks</div>
<div class="big">
<?= $highRisk ?>
</div>
</div>
<div class="card">
<div class="muted">Your virtual cash</div>
<div class="big">BDT <?= number_format($user['cash'],2) ?>
</div>
</div>
</div>
<div class="card-row">
<div class="card">
<div class="muted">Top gainers</div>
<?php foreach($gainers as $s): ?>
<p>
<?= htmlspecialchars($s['symbol']) ?> — <?= number_format($s['change'],2) ?>%</p>
<?php endforeach;
?>
</div>
<div class="card">
<div class="muted">Top losers</div>
<?php foreach($losers as $s): ?>
<p>
<?= htmlspecialchars($s['symbol']) ?> — <?= number_format($s['change'],2) ?>%</p>
<?php endforeach;
?>
</div>
<div class="card">
<div class="muted">Most active (volume)</div>
<?php foreach($activeStocks as $s): ?>
<p>
<?= htmlspecialchars($s['symbol']) ?> — <?= number_format($s['volume']) ?>
</p>
<?php endforeach;
?>
</div>
</div>
<div class="card">
<h2>Market snapshot</h2>
<table>
<tr>
<th>Company</th>
<th>Symbol</th>
<th>Price</th>
<th>P/E</th>
<th>EPS</th>
<th>Health</th>
</tr>
<?php foreach($stocks as $s): ?>
<tr>
<td>
<?= htmlspecialchars($s['name']) ?>
</td>
<td>
<?= htmlspecialchars($s['symbol']) ?>
</td>
<td>
<?= number_format($s['price'],2) ?>
</td>
<td>
<?= number_format($s['pe'],1) ?>
</td>
<td>
<?= number_format($s['eps'],2) ?>
</td>
<td>
<?= (int)$s['health'] ?>
</td>
</tr>
<?php endforeach;
?>
</table>
<?php if(!$stocks): ?>
<p class="muted">No stock records found. Add stock records to the stocks table to display market data.</p>
<?php endif;
?>
</div>
</body>
</html>