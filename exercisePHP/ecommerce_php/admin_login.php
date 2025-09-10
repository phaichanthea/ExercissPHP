<?php
require_once 'functions.php';
// very simple admin auth (hardcoded)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if ($_POST['user']=='admin' && $_POST['pass']=='admin123') {
        $_SESSION['admin'] = true;
        header('Location: admin_products.php'); exit;
    } else { $err='Invalid'; }
}
?>
<!doctype html><html><body>
<h2>Admin Login</h2>
<form method='post'>
<label>Username <input name='user'></label><br>
<label>Password <input name='pass' type='password'></label><br>
<button>Login</button>
</form>
</body></html>