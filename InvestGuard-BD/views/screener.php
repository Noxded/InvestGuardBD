<!DOCTYPE html>
<html lang="en">
<head>
<title>InvestGuard BD - Stock Screener</title>
<link rel="stylesheet" href="../assets/style.css">
</head>
<body>
<?php $active='screener';
include __DIR__.'/sidebar.php';
?>
<main>
<div class="note">Filter stocks using values stored in your database.</div>
<h1>Stock Screener</h1>
<div class="card" style="margin-bottom:16px">
<form method="get" class="filters">
<div>
<label>Company name or symbol:</label>
<input type="text" name="search" value="<?= htmlspecialchars($search) ?>" placeholder="e.g. GP">
</div>
<div>
<label>Sector:</label>
<select name="sector">
<option value="">All sectors</option>
<?php foreach($sectors as $sector): ?>
<option <?= $sector===$selectedSector?'selected':'' ?>>
<?= htmlspecialchars($sector) ?>
</option>
<?php endforeach;
?>
</select>
</div>
<div>
<label>Maximum P/E ratio:</label>
<input type="number" step="0.01" name="max_pe" value="<?= htmlspecialchars($maxPe) ?>">
</div>
<div>
<label>Minimum EPS:</label>
<input type="number" step="0.01" name="min_eps" value="<?= htmlspecialchars($minEps) ?>">
</div>
<div>
<label>Minimum health score:</label>
<input type="number" min="0" max="100" name="min_health" value="<?= htmlspecialchars($minHealth) ?>">
</div>
<div>
<label>Risk status:</label>
<select name="risk">
<option value="">Any</option>
<option value="safe" <?= $risk==='safe'?'selected':'' ?>>Low risk</option>
<option value="mod" <?= $risk==='mod'?'selected':'' ?>>Moderate</option>
<option value="high" <?= $risk==='high'?'selected':'' ?>>High risk</option>
</select>
</div>
<div>
<label>Sort by:</label>
<select name="sort">
<?php foreach(['symbol'=>'Symbol','health'=>'Health score (high first)','pe'=>'P/E ratio (low first)','eps'=>'EPS (high first)','price'=>'Price (high first)'] as $k=>$v): ?>
<option value="<?= $k ?>" <?= $sort===$k?'selected':'' ?>>
<?= $v ?>
</option>
<?php endforeach;
?>
</select>
</div>
<div>
<button type="submit">Apply filters</button>
<a href="../controllers/screener.php">Reset</a>
</div>
</form>
</div>
<p class="muted">
<?= count($stocks) ?> matching companies</p>
<div class="card tablewrap">
<table>
<thead>
<tr>
<th>Company Name</th>
<th>Symbol</th>
<th>Sector</th>
<th>Current Price</th>
<th>EPS</th>
<th>P/E Ratio</th>
<th>Health Score</th>
<th>Risk Status</th>
<th>Action</th>
</tr>
</thead>
<tbody>
<?php foreach($stocks as $s): ?>
<tr>
<td>
<?= htmlspecialchars($s['name']) ?>
</td>
<td>
<?= htmlspecialchars($s['symbol']) ?>
</td>
<td>
<?= htmlspecialchars($s['sector']) ?>
</td>
<td>
<?= number_format($s['price'],2) ?>
</td>
<td>
<?= number_format($s['eps'],2) ?>
</td>
<td>
<?= number_format($s['pe'],1) ?>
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
<a class="buy" href="../controllers/analyzer.php?symbol=<?= urlencode($s['symbol']) ?>">Analyze</a>
</td>
</tr>
<?php endforeach;
?>
</tbody>
</table>
<?php if(!$stocks): ?>
<p class="muted">No matching stock data found.</p>
<?php endif;
?>
</div>
</main>
</body>
</html>