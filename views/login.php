<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>InvestGuard BD - Login</title>
<link rel="stylesheet" href="../assets/style.css">
<style>body.auth-page{margin:0;padding:50px 16px}.auth{width:100%;max-width:380px;margin:0 auto}.auth h1{text-align:center;font-size:26px}.auth .card{padding:24px}.auth h3{margin-top:0}.auth input{width:100%;box-sizing:border-box;padding:10px;margin-top:4px;border:1px solid #ccc;border-radius:10px}.auth button{width:100%;margin-top:18px;padding:11px;cursor:pointer}.auth p.muted{text-align:center}.auth a{color:#6f8f79;font-weight:bold}</style>
</head>
<body class="auth-page">
<div class="auth">
<h1>🛡️ InvestGuard BD</h1>
<div class="card">
<h3>Login</h3>
<form method="post">
<label>Email</label>
<input type="email" name="email" value="<?= htmlspecialchars($email) ?>" required>
<label>Password</label>
<input type="password" name="password" required>
<button type="submit">Login</button>
<p style="text-align:center;color:#9e4a4a;">
<?= htmlspecialchars($error) ?>
</p>
</form>
<p class="muted">No account? <a href="../controllers/registration.php">Register here</a>
</p>
</div>
</div>
</body>
</html>