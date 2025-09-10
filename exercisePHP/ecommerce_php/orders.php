<?php require_once 'header.php';
if (!isset($_SESSION['cus_id'])){ header('Location: login.php'); exit; }
$stmt = $mysqli->prepare("SELECT * FROM orders WHERE cus_id=? ORDER BY created_at DESC");
$stmt->bind_param('i',$_SESSION['cus_id']);
$stmt->execute();
$orders = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
?>
<h2>My Orders</h2>
<?php if(empty($orders)) echo "<p>No orders yet.</p>"; else { ?>
  <ul>
  <?php foreach($orders as $o): ?>
    <li>Order #<?= $o['order_id'] ?> — <?= $o['status'] ?> — Total <?= number_format($o['total_amount'],2) ?> — <a href='order_view.php?id=<?= $o['order_id'] ?>'>View</a></li>
  <?php endforeach; ?>
  </ul>
<?php } ?>
<?php require_once 'footer.php'; ?>