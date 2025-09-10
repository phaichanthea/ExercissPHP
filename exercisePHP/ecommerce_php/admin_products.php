<?php require_once 'functions.php';
if (!isset($_SESSION['admin'])){ header('Location: admin_login.php'); exit; }
$res = $mysqli->query("SELECT * FROM products ORDER BY pro_id DESC");
$prods = $res->fetch_all(MYSQLI_ASSOC);
require_once 'header.php';
?>
<h2>Admin - Products</h2>
<p><a href='admin_add_product.php'>Add product</a></p>
<table>
<thead><tr><th>ID</th><th>Name</th><th>Price</th><th>Action</th></tr></thead><tbody>
<?php foreach($prods as $p): ?>
<tr><td><?= $p['pro_id'] ?></td><td><?= esc($p['name']) ?></td><td><?= number_format($p['price'],2) ?></td>
<td><a href='admin_edit_product.php?id=<?= $p['pro_id'] ?>'>Edit</a> | <a href='admin_delete_product.php?id=<?= $p['pro_id'] ?>' onclick="return confirm('Delete?')">Delete</a></td></tr>
<?php endforeach; ?>
</tbody></table>
<?php require_once 'footer.php'; ?>