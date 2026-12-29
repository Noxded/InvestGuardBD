<!DOCTYPE html>
<html>
<head>
<title>Tax Calculator</title>
<link rel="stylesheet" href="../assets/style.css">
</head>
<body>
<?php $active='tax';
include __DIR__.'/sidebar.php';
?>
<h1>Tax Rebate Calculator</h1>
<div class="note">Illustrative model only, not an official NBR assessment or guaranteed rebate. Assumptions are editable and may differ from current NBR rules.</div>
<div class="two-col">
<div class="card">
<p style="color:#9e4a4a">
<?= htmlspecialchars($message) ?>
</p>
<form method="post">
<label>Annual income (BDT)</label>
<input type="number" name="income" min="0" step="0.01" required>
<label>Total eligible investment (BDT)</label>
<input type="number" name="investment" min="0" step="0.01" required>
<label>Tax payable before rebate (BDT)</label>
<input type="number" name="tax_before" min="0" step="0.01" required>
<h3>Assumptions</h3>
<label>Rebate rate (%)</label>
<input type="number" name="rate" value="15" min="0" max="100" step="0.01">
<label>Max eligible investment (% of income)</label>
<input type="number" name="max_pct" value="20" min="0" max="100" step="0.01">
<label>Absolute cap on eligible investment (BDT)</label>
<input type="number" name="cap" value="10000000" min="0" step="0.01">
<br>
<button type="submit">Calculate</button>
</form>
</div>
<div class="card">
<div class="muted">Calculation result</div>
<?php if($result!==null): ?>
<p>Eligible investment: BDT <?= number_format($result['eligible'],2) ?>
</p>
<p>Estimated rebate: BDT <?= number_format($result['rebate'],2) ?>
</p>
<h2>Estimated tax after rebate: BDT <?= number_format($result['after'],2) ?>
</h2>
<?php else: ?>
<p>Enter your figures and press Calculate.</p>
<?php endif;
?>
</div>
</div>
</body>
</html>