<?php require_once 'header.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email']);
    $pass = $_POST['password'];
    $stmt = $mysqli->prepare("SELECT cus_id,name,password FROM customers WHERE email=?");
    $stmt->bind_param('s',$email);
    $stmt->execute();
    $res = $stmt->get_result();
    if ($row = $res->fetch_assoc()){
        if (password_verify($pass, $row['password'])){
            $_SESSION['cus_id'] = $row['cus_id'];
            $_SESSION['cus_name'] = $row['name'];
            // handle after-login add-to-cart
            if (isset($_SESSION['after_login_add'])){
                $a = $_SESSION['after_login_add'];
                unset($_SESSION['after_login_add']);
                header('Location: cart_actions.php'); exit;
            }
            header('Location: index.php'); exit;
        } else { echo "<p>Invalid credentials.</p>"; }
    } else { echo "<p>User not found.</p>"; }
}
?>
<h2>Login</h2>
<form method='post'>
  <label>Email <input name='email' type='email' required></label><br>
  <label>Password <input name='password' type='password' required></label><br>
  <button>Login</button>
</form>
<?php require_once 'footer.php'; ?>