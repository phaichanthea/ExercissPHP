<?php require_once 'header.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    // create customer
    $stmt = $mysqli->prepare("INSERT INTO customers (name,email,password,created_at) VALUES (?,?,?,UNIX_TIMESTAMP())");
    $stmt->bind_param('sss',$name,$email,$password);
    if ($stmt->execute()){
        $_SESSION['cus_id'] = $mysqli->insert_id;
        $_SESSION['cus_name'] = $name;
        header('Location: index.php'); exit;
    } else { echo "<p>Error: " . esc($mysqli->error) . "</p>"; }
}
?>
<h2>Register</h2>
<form method='post'>
  <label>Name <input name='name' required></label><br>
  <label>Email <input name='email' type='email' required></label><br>
  <label>Password <input name='password' type='password' required></label><br>
  <button>Register</button>
</form>
<?php require_once 'footer.php'; ?>