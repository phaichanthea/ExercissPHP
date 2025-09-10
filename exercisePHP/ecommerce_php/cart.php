<?php require_once 'header.php';
if (!isset($_SESSION['cus_id'])) {
  echo "<p>Please <a href='login.php'>login</a> to view your cart.</p>";
  require_once 'footer.php'; exit;
}
$cart_id = ensure_cart($_SESSION['cus_id']);
$items = cart_items_for($cart_id);
$total = 0;
?>
<h2>Your Cart</h2>
<?php if(empty($items)): ?>
  <p>Your cart is empty.</p>
<?php else: ?>
  <table>
    <thead><tr><th>Product</th><th>Price</th><th>Qty</th><th>Line</th><th>Action</th></tr></thead>
    <tbody>
    <?php foreach($items as $it): $line = $it['price'] * $it['quantity']; $total += $line; ?>
      <tr>
        <td><?= esc($it['name']) ?></td>
        <td><?= number_format($it['price'],2) ?></td>
        <td>
          <form style='display:inline' method='post' action='cart_actions.php'>
            <input type='hidden' name='action' value='update'>
            <input type='hidden' name='id' value='<?= $it['id'] ?>'>
            <input name='qty' value='<?= $it['quantity'] ?>' size='3'>
            <button>Update</button>
          </form>
        </td>
        <td><?= number_format($line,2) ?></td>
        <td>
          <form method='post' action='cart_actions.php'>
            <input type='hidden' name='action' value='remove'>
            <input type='hidden' name='id' value='<?= $it['id'] ?>'>
            <button>Remove</button>
          </form>
        </td>
      </tr>
    <?php endforeach; ?>
    </tbody>
  </table>
  <p><strong>Total: <?= number_format($total,2) ?></strong></p>
  <p><a href='checkout.php'>Proceed to Checkout</a></p>
<?php endif; ?>
<?php require_once 'footer.php'; ?>