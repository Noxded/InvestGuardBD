<!DOCTYPE html>
<html>
<head>
<title>Paper Trading</title>
<link rel="stylesheet" href="../assets/style.css">
</head>
<body>
<?php $active='trade';
include __DIR__.'/sidebar.php';
?>
<div class="note">    Virtual trading only. Trades use the stock prices stored in the database.</div>
<h2>Paper Trading</h2>
<div class="card">
<p style="color:#9e4a4a">
<?= htmlspecialchars($message) ?>
</p>
<form method="post">
<label for="Stock">Stock</label>
<select name="symbol" id="Stock" required>
<?php foreach($stocks as $s): ?>
<option value="<?= htmlspecialchars($s['symbol']) ?>">
<?= htmlspecialchars($s['symbol'].' - '.$s['name'].' (BDT '.number_format($s['price'],2).')') ?>
</option>
<?php endforeach;
?>
</select>
<br>
<br>
<label for="Quantity">Quantity:</label>
<input type="number" name="quantity" id="Quantity" min="1" step="1" required>
<br>
<br>
<button type="submit" name="action" value="BUY">Buy</button>
<button type="submit" name="action" value="SELL">Sell</button>
</form>
<?php if(!$stocks): ?>
<p class="muted">No stock records available for trading.</p>
<?php endif;
?>
</div>
</body>
</html>