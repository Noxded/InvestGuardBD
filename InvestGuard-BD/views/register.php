<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>InvestGuard BD - Register</title>
<link rel="stylesheet" href="../assets/style.css">
<style>body.auth-page{margin:0;padding:40px 16px}.auth{width:100%;max-width:400px;margin:0 auto}.auth h1{text-align:center;font-size:26px}.auth .card{padding:24px}.auth h3{margin-top:0}.auth input,.auth select{width:100%;box-sizing:border-box;padding:10px;margin-top:4px;border:1px solid #ccc;border-radius:10px}.auth button{width:100%;margin-top:18px;padding:11px;cursor:pointer}.auth p.muted{text-align:center}.auth a{color:#6f8f79;font-weight:bold}.error{color:#9e4a4a}</style>
</head>
<body class="auth-page">
<div class="auth">
<h1>🛡️ InvestGuard BD</h1>
<div class="card">
<h3>Create account</h3>
<p class="error">
<?= htmlspecialchars($error) ?>
</p>
<form method="post">
<label>Full name</label>
<input type="text" name="name" required>
<label>Gender</label>
<select name="gender" required>
<option value="">Select gender</option>
<option>Male</option>
<option>Female</option>
<option>Other</option>
</select>
<label>Phone number</label>
<input type="tel" name="phone" placeholder="01XXXXXXXXX" required>
<label>Email address</label>
<input type="email" name="email" required>
<label>Password</label>
<input type="password" name="password" minlength="6" required>
<label>Confirm password</label>
<input type="password" name="confirm" required>
<button type="submit">Create account</button>
</form>
<p class="muted">Already have an account? <a href="../controllers/login.php">Login</a>
</p>
</div>
</div>
</body>
</html>