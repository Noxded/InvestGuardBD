<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>InvestGuard BD - Stock Analyzer</title>
<link rel="stylesheet" href="../assets/style.css">
</head>
<body>
<?php $active='analyzer';
include __DIR__.'/sidebar.php';
?>
<main>
<div class="note">Analysis is based on the selected stock record and stored price history. Not investment advice.</div>
<div class="row">
<h1>Stock Analyzer</h1>
<form method="get">
<label for="stockPicker">Select stock:</label>
<select id="stockPicker" name="symbol" onchange="this.form.submit()">
<?php foreach($allStocks as $s): ?>
<option value="<?= htmlspecialchars($s['symbol']) ?>" <?= $stock && $stock['symbol']===$s['symbol']?'selected':'' ?>>
<?= htmlspecialchars($s['symbol'].' - '.$s['name']) ?>
</option>
<?php endforeach;
?>
</select>
</form>
</div>
<?php if($stock): ?>
<div class="grid">
<div class="card">
<div class="muted">Current price</div>
<div class="big">BDT <?= number_format($stock['price'],2) ?>
</div>
</div>
<div class="card">
<div class="muted">Earnings per share</div>
<div class="big">
<?= number_format($stock['eps'],2) ?>
</div>
</div>
<div class="card">
<div class="muted">P/E ratio</div>
<div class="big">
<?= number_format($stock['pe'],1) ?>
</div>
</div>
</div>
<div class="two-col">
<div class="card">
<h3>Fundamental health</h3>
<p>
<span class="badge <?= $riskClass ?>">Health score: <?= (int)$stock['health'] ?>
</span>
</p>
<p>Sector: <?= htmlspecialchars($stock['sector']) ?>
</p>
</div>
<div class="card">
<h3>Risk summary</h3>
<p>
<span class="badge <?= $riskClass ?>">
<?= $risk ?>
</span>
</p>
<p>
<?= htmlspecialchars($reason) ?>
</p>
</div>
</div>
<div class="card">
<h3>Price &amp; volume chart</h3>
<p>
<a class="buy" style="display:inline-block;<?= $days===7?'':'background-color:#cccccc;color:#333333;' ?>" href="?symbol=<?= urlencode($stock['symbol']) ?>&days=7">Last 7 days</a>
<a class="buy" style="display:inline-block;<?= $days===30?'':'background-color:#cccccc;color:#333333;' ?>" href="?symbol=<?= urlencode($stock['symbol']) ?>&days=30">Last 30 days</a>
</p>
<?php if($chartLabels): ?>
<div style="position:relative;height:320px;">
<canvas id="priceChart"></canvas>
</div>
<script src="../assets/chart.umd.js"></script>
<script>
new Chart(document.getElementById('priceChart'), {
    data: {
        labels: <?= json_encode($chartLabels, JSON_HEX_TAG) ?>,
        datasets: [
            {
                type: 'line',
                label: 'Close price (BDT)',
                data: <?= json_encode($chartPrices) ?>,
                borderColor: '#6f8f79',
                backgroundColor: '#6f8f79',
                tension: 0.25,
                yAxisID: 'yPrice',
                order: 0
            },
            {
                type: 'bar',
                label: 'Volume',
                data: <?= json_encode($chartVolumes) ?>,
                backgroundColor: 'rgba(111, 143, 121, 0.25)',
                yAxisID: 'yVolume',
                order: 1
            }
        ]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        scales: {
            yPrice: {
                position: 'left',
                title: { display: true, text: 'Close price (BDT)' }
            },
            yVolume: {
                position: 'right',
                grid: { drawOnChartArea: false },
                title: { display: true, text: 'Volume' }
            }
        }
    }
});
</script>
<?php else: ?>
<p class="muted">No price history is available for this stock, so the chart cannot be drawn.</p>
<?php endif; ?>
</div>
<div class="card">
<h3>Price history</h3>
<table>
<tr>
<th>Date</th>
<th>Close price</th>
<th>Volume</th>
</tr>
<?php foreach($history as $h): ?>
<tr>
<td>
<?= htmlspecialchars($h['trade_date']) ?>
</td>
<td>
<?= number_format($h['close_price'],2) ?>
</td>
<td>
<?= number_format($h['volume']) ?>
</td>
</tr>
<?php endforeach;
?>
</table>
<?php if(!$history): ?>
<p class="muted">No price history is available for this stock.</p>
<?php endif;
?>
</div>
<?php else: ?>
<p class="muted">No stock data found. Add records to the stocks table first.</p>
<?php endif;
?>
</main>
</body>
</html>