<!DOCTYPE html>
<html lang="en">
<head>
<title>InvestGuard BD - Market Watch</title>
<link rel="stylesheet" href="../assets/style.css">
</head>
<body>
<?php $active='market';
include __DIR__.'/sidebar.php';
?>
<div class="note">Database-driven stock information for educational use. Not real-time DSE data and not investment advice.</div>
<h1>Market Watch</h1>
<div class="card">
<table>
<thead>
<tr>
<th>Symbol</th>
<th>Company</th>
<th>Price</th>
<th>Change %</th>
<th>Volume</th>
<th>Risk</th>
<th>
</th>
</tr>
</thead>
<tbody>
<?php foreach($stocks as $s): ?>
<tr>
<td>
<b>
<?= htmlspecialchars($s['symbol']) ?>
</b>
</td>
<td>
<?= htmlspecialchars($s['name']) ?>
</td>
<td>
<?= number_format($s['price'],2) ?>
</td>
<td class="<?= $s['change']>=0?'pos':'neg' ?>">
<?= $s['change']>=0?'+':'' ?>
<?= number_format($s['change'],2) ?>%</td>
<td>
<?= number_format($s['volume']) ?>
</td>
<td>
<span class="badge <?= $s['riskClass'] ?>">
<?= $s['risk'] ?>
</span>
</td>
<td>
<a href="../controllers/analyzer.php?symbol=<?= urlencode($s['symbol']) ?>" class="view-btn">View</a>
</td>
</tr>
<?php endforeach;
?>
</tbody>
</table>
<?php if(!$stocks): ?>
<p class="muted">No stock records found in database.</p>
<?php endif;
?>
</div>
</body>
</html>