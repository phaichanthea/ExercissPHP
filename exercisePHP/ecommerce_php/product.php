<?php require_once 'header.php';
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$p = get_product($id);
if (!$p){ echo "<p>Product not found.</p>"; require_once 'footer.php'; exit; }
?>
<h2><?= esc($p['name']) ?></h2>
<p>Price: <?= number_format($p['price'],2) ?></p>
<p><?= nl2br(esc($p['description'])) ?></p>

<form method='post' action='cart_actions.php'>
  <input type='hidden' name='action' value='add'>
  <input type='hidden' name='pro_id' value='<?= $p['pro_id'] ?>'>
  <label>Quantity <input type='number' name='qty' value='1' min='1'></label>
  <button type='submit'>Add to cart</button>
</form>

<?php require_once 'footer.php'; ?>