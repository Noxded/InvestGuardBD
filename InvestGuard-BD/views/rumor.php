<!DOCTYPE html>
<html>
<head>
<title>Rumor Detector & Risk Analysis</title>
<link rel="stylesheet" href="../assets/style.css">
</head>
<body>
<?php $active='rumor';
include __DIR__.'/sidebar.php';
?>
<div class="note">These are predefined educational risk rules. They are not verified rumor detection, proof of manipulation, or investment advice.</div>
<h1>Rumor Detector & Risk Analysis</h1>
<div class="note">Rules: P/E above 40, health score below 45, sharp price increase with weaker fundamentals, or very low EPS relative to price.</div>
<div class="card">
<table>
<tr>
<th>Company</th>
<th>Symbol</th>
<th>Price</th>
<th>P/E</th>
<th>EPS</th>
<th>Health</th>
<th>Verdict</th>
<th>Reason for flagging</th>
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
<td>
<span class="badge <?= $s['riskClass'] ?>">
<?= $s['risk'] ?>
</span>
</td>
<td>
<?= htmlspecialchars($s['reason']) ?>
</td>
</tr>
<?php endforeach;
?>
</table>
<?php if(!$stocks): ?>
<p class="muted">No stock data found in database.</p>
<?php endif;
?>
</div>
</body>
</html>