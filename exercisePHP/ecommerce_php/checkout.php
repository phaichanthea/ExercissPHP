<?php require_once 'header.php';
if (!isset($_SESSION['cus_id'])){ header('Location: login.php'); exit; }
$cart_id = ensure_cart($_SESSION['cus_id']);
$items = cart_items_for($cart_id);
if (empty($items)){ echo "<p>Your cart is empty.</p>"; require_once 'footer.php'; exit; }
$total = 0; foreach($items as $it) $total += $it['price']*$it['quantity'];
?>
<h2>Checkout</h2>
<p>Total: <?= number_format($total,2) ?></p>
<form method='post' action='place_order.php'>
  <label>Shipping address<br><textarea name='address' required></textarea></label><br>
  <label>Payment method
    <select name='method'>
      <option>Cash on Delivery</option>
      <option>MockPay</option>
    </select>
  </label><br>
  <button>Place Order</button>
</form>
<?php require_once 'footer.php'; ?>