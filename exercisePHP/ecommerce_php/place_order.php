<?php require_once 'functions.php';
if ($_SERVER['REQUEST_METHOD'] !== 'POST') { header('Location: index.php'); exit; }
if (!isset($_SESSION['cus_id'])){ header('Location: login.php'); exit; }
$cart_id = ensure_cart($_SESSION['cus_id']);
$items = cart_items_for($cart_id);
if (empty($items)){ header('Location: cart.php'); exit; }
$address = $_POST['address'];
$method = $_POST['method'];
$total = 0; foreach($items as $it) $total += $it['price']*$it['quantity'];
// create order
$stmt = $mysqli->prepare("INSERT INTO orders (cus_id,total_amount,status,payment_method,shipping_address,created_at) VALUES (?,?,?,?,?,CURRENT_TIMESTAMP())");
$stmt->bind_param('idsss', $_SESSION['cus_id'], $total, $status='pending', $method, $address);
$stmt->execute();
$order_id = $mysqli->insert_id;
// insert items
$ins = $mysqli->prepare("INSERT INTO order_items (order_id,pro_id,quantity,price) VALUES (?,?,?,?)");
foreach($items as $it){
  $ins->bind_param('iiid',$order_id,$it['pro_id'],$it['quantity'],$it['price']);
  $ins->execute();
}
// create payment record (mock)
$pay = $mysqli->prepare("INSERT INTO payments (order_id,amount,method,status,transaction_id,created_at) VALUES (?,?,?,?,?,CURRENT_TIMESTAMP())");
$tid = 'T' . time() . rand(100,999);
$pay->bind_param('idsss',$order_id,$total,$method,$pstatus='pending',$tid);
$pay->execute();
// clear cart items
$del = $mysqli->prepare("DELETE FROM cart_items WHERE cart_id=?");
$del->bind_param('i',$cart_id);
$del->execute();
header('Location: orders.php'); exit;
?>