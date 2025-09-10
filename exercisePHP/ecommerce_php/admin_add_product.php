<?php require_once 'functions.php';
if (!isset($_SESSION['admin'])){ header('Location: admin_login.php'); exit; }
if ($_SERVER['REQUEST_METHOD']==='POST'){
    $name = $_POST['name']; $price = (float)$_POST['price']; $desc = $_POST['description'];
    $stmt = $mysqli->prepare("INSERT INTO products (name,price,description,created_at,updated_at,image) VALUES (?,?,?,CURRENT_TIMESTAMP(),CURRENT_TIMESTAMP(),?)");
    $img = 'placeholder.jpg';
    $stmt->bind_param('sdss',$name,$price,$desc,$img);
    if ($stmt->execute()) header('Location: admin_products.php');
}
require_once 'header.php';
?>
<h2>Add Product</h2>
<form method='post'>
<label>Name <input name='name' required></label><br>
<label>Price <input name='price' required></label><br>
<label>Description <textarea name='description'></textarea></label><br>
<button>Add</button>
</form>
<?php require_once 'footer.php'; ?>