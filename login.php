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
  <title>MedLife — Login</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
  <link rel="stylesheet" href="style.css">
</head>
<body class="login-page">

<div class="login-split">
  <!-- LEFT SIDE -->
  <div class="login-left">
    <div class="login-brand">
      <div class="logo-icon"><i class="fas fa-heartbeat"></i></div>
      <h1>Med<span>Life</span></h1>
    </div>

    <div class="login-left-content">
      <h2>Your health journey,<br>intelligently managed.</h2>
      <p>Book appointments, track medications, check symptoms, and manage medical expenses — all in one place with AI-powered assistance.</p>
    </div>

    <div class="login-features">
      <div class="login-feature">
        <div class="fi">🤖</div>
        AI-Powered Symptom Checker
      </div>
      <div class="login-feature">
        <div class="fi">📅</div>
        Smart Appointment Booking
      </div>
      <div class="login-feature">
        <div class="fi">💊</div>
        Medicine Schedule & Reminders
      </div>
      <div class="login-feature">
        <div class="fi">💳</div>
        Medical Expense Tracking
      </div>
    </div>
  </div>

  <!-- RIGHT SIDE -->
  <div class="login-right">
    <h2>Welcome back</h2>
    <p class="subtitle">Sign in to your MedLife account</p>

    <?php if (isset($_GET['error'])): ?>
      <div class="alert alert-error">
        <i class="fas fa-exclamation-circle"></i>
        Invalid credentials. Please try again.
      </div>
    <?php endif; ?>

    <form action="auth_action.php" method="POST">
      <input type="hidden" name="action" value="login">

      <div class="form-group">
        <label>Email Address</label>
        <input type="email" name="email" required placeholder="you@example.com" autofocus>
      </div>

      <div class="form-group">
        <label>Password</label>
        <input type="password" name="password" required placeholder="Enter your password">
      </div>

      <button type="submit" class="btn btn-primary btn-block btn-lg" style="margin-top:6px;">
        <i class="fas fa-sign-in-alt"></i> Sign In
      </button>
    </form>

    <p style="text-align:center; margin-top:20px; font-size:0.875rem; color:var(--text-muted);">
      Don't have an account?
      <a href="register.php" style="color:var(--blue-600); font-weight:600;">Create one free</a>
    </p>
  </div>
</div>

</body>
</html>
