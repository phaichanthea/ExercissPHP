<?php require_once 'header.php';
if (!isset($_SESSION['cus_id'])){ header('Location: login.php'); exit; }
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$stmt = $mysqli->prepare("SELECT * FROM orders WHERE order_id=? AND cus_id=?");
$stmt->bind_param('ii',$id,$_SESSION['cus_id']);
$stmt->execute();
$order = $stmt->get_result()->fetch_assoc();
if (!$order){ echo "<p>Order not found.</p>"; require_once 'footer.php'; exit; }
$stmt = $mysqli->prepare("SELECT oi.*, p.name FROM order_items oi JOIN products p ON oi.pro_id=p.pro_id WHERE oi.order_id=?");
$stmt->bind_param('i',$id);
$stmt->execute();
$items = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
?>
<h2>Order #<?= $order['order_id'] ?></h2>
<p>Status: <?= esc($order['status']) ?></p>
<p>Shipping address: <?= nl2br(esc($order['shipping_address'])) ?></p>
<table>
  <thead><tr><th>Product</th><th>Qty</th><th>Price</th></tr></thead>
  <tbody>
    <?php foreach($items as $it): ?>
      <tr><td><?= esc($it['name']) ?></td><td><?= $it['quantity'] ?></td><td><?= number_format($it['price'],2) ?></td></tr>
    <?php endforeach; ?>
  </tbody>
</table>
<?php require_once 'footer.php'; ?>