<nav class="sidebar">
  <div class="logo">🛡️ InvestGuard BD</div>
  <a href="../controllers/dashboard.php" class="menu-item <?= $active==='overview'?'active':'' ?>">📊 Overview</a>
  <a href="../controllers/marketWatch.php" class="menu-item <?= $active==='market'?'active':'' ?>">📈 Market Watch</a>
  <a href="../controllers/screener.php" class="menu-item <?= $active==='screener'?'active':'' ?>">🔍 Stock Screener</a>
  <a href="../controllers/analyzer.php" class="menu-item <?= $active==='analyzer'?'active':'' ?>">🧪 Stock Analyzer</a>
  <a href="../controllers/rumor.php" class="menu-item <?= $active==='rumor'?'active':'' ?>">⚠️ Rumor Detector</a>
  <a href="../controllers/portfolio.php" class="menu-item <?= $active==='portfolio'?'active':'' ?>">💼 My Portfolio</a>
  <a href="../controllers/paperTrading.php" class="menu-item <?= $active==='trade'?'active':'' ?>">🔄 Paper Trading</a>
  <a href="../controllers/tax.php" class="menu-item <?= $active==='tax'?'active':'' ?>">🧾 Tax Calculator</a>
  <a href="../controllers/logout.php" class="menu-item">🚪 Logout</a>
</nav>
