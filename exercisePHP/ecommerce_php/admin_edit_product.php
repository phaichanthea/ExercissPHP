<?php require_once 'functions.php';
if (!isset($_SESSION['admin'])){ header('Location: admin_login.php'); exit; }
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$p = get_product($id);
if (!$p){ echo 'Not found'; exit; }
if ($_SERVER['REQUEST_METHOD']==='POST'){
    $name = $_POST['name']; $price = (float)$_POST['price']; $desc = $_POST['description'];
    $stmt = $mysqli->prepare("UPDATE products SET name=?,price=?,description=?,updated_at=CURRENT_TIMESTAMP() WHERE pro_id=?");
    $stmt->bind_param('sdsi',$name,$price,$desc,$id);
    if ($stmt->execute()) header('Location: admin_products.php');
}
require_once 'header.php';
?>
<h2>Edit Product</h2>
<form method='post'>
<label>Name <input name='name' value='<?= esc($p['name']) ?>' required></label><br>
<label>Price <input name='price' value='<?= esc($p['price']) ?>' required></label><br>
<label>Description <textarea name='description'><?= esc($p['description']) ?></textarea></label><br>
<button>Save</button>
</form>
<?php require_once 'footer.php'; ?>