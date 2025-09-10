<?php require_once 'functions.php'; ?>
<!doctype html>
<html>
<head><meta charset="utf-8"><title>Simple Shop</title>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/water.css@2/out/water.css">
</head><body>
<header><h1><a href='index.php'>Simple Shop</a></h1>
<nav>
<?php if(isset($_SESSION['cus_id'])): ?>
  Hello, <?= esc($_SESSION['cus_name']) ?> | <a href='cart.php'>Cart</a> | <a href='orders.php'>My Orders</a> | <a href='logout.php'>Logout</a>
<?php else: ?>
  <a href='login.php'>Login</a> | <a href='register.php'>Register</a> | <a href='cart.php'>Cart</a>
<?php endif; ?>
</nav></header><main>