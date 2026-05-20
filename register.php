<?php
session_start();
if (isset($_SESSION['user_id'])) {
    header("Location: dashboard.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>MedLife — Create Account</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
  <link rel="stylesheet" href="style.css">
</head>
<body class="login-page">

<div class="login-split">
  <div class="login-left">
    <div class="login-brand">
      <div class="logo-icon"><i class="fas fa-heartbeat"></i></div>
      <h1>Med<span>Life</span></h1>
    </div>
    <div class="login-left-content">
      <h2>Join thousands managing their health smarter.</h2>
      <p>Free to join. No credit card required. Start tracking your health journey in minutes.</p>
    </div>
    <div class="login-features">
      <div class="login-feature"><div class="fi">🔒</div> Secure & private health records</div>
      <div class="login-feature"><div class="fi">🏥</div> Access to 500+ hospitals across India</div>
      <div class="login-feature"><div class="fi">🤖</div> AI health assistant included</div>
    </div>
  </div>

  <div class="login-right" style="padding:32px 40px;">
    <h2>Create your account</h2>
    <p class="subtitle">Join MedLife — it's completely free</p>

    <?php if (isset($_GET['error'])): ?>
      <div class="alert alert-error">
        <i class="fas fa-exclamation-circle"></i>
        <?php echo htmlspecialchars($_GET['error']); ?>
      </div>
    <?php endif; ?>

    <form action="auth_action.php" method="POST">
      <input type="hidden" name="action" value="register">

      <div class="form-group">
        <label>Full Name</label>
        <input type="text" name="name" required placeholder="Your full name" autofocus>
      </div>

      <div class="form-row">
        <div class="form-group">
          <label>Email Address</label>
          <input type="email" name="email" required placeholder="you@example.com">
        </div>
        <div class="form-group">
          <label>Password</label>
          <input type="password" name="password" required placeholder="Create a password">
        </div>
      </div>

      <div class="form-group">
        <label>City</label>
        <select name="city" required>
          <option value="">— Select your city —</option>
          <?php foreach (['Delhi', 'Mumbai', 'Bangalore', 'Chennai', 'Hyderabad', 'Kolkata', 'Pune', 'Gurgaon', 'Chandigarh', 'Lucknow', 'Jaipur', 'Kochi', 'Vellore', 'Faridabad', 'Patna', 'Ranchi', 'Nagercoil'] as $city): ?>
            <option value="<?php echo $city; ?>"><?php echo $city; ?></option>
          <?php endforeach; ?>
        </select>
      </div>

      <button type="submit" class="btn btn-primary btn-block btn-lg" style="margin-top:4px;">
        <i class="fas fa-user-plus"></i> Create Account
      </button>
    </form>

    <p style="text-align:center; margin-top:20px; font-size:0.875rem; color:var(--text-muted);">
      Already have an account?
      <a href="login.php" style="color:var(--blue-600); font-weight:600;">Sign in</a>
    </p>
  </div>
</div>

</body>
</html>
