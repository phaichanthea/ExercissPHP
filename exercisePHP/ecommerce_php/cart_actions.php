<?php
require_once 'functions.php';
if ($_SERVER['REQUEST_METHOD'] !== 'POST') { header('Location: index.php'); exit; }
$action = $_POST['action'] ?? '';
if ($action === 'add') {
    $pro_id = (int)$_POST['pro_id'];
    $qty = max(1,(int)$_POST['qty']);
    if (!isset($_SESSION['cus_id'])) {
        // simple behavior: redirect to login and after login user can add again.
        $_SESSION['after_login_add'] = ['pro_id'=>$pro_id,'qty'=>$qty];
        header('Location: login.php');
        exit;
    }
    $cart_id = ensure_cart($_SESSION['cus_id']);
    // check if exists
    global $mysqli;
    $stmt = $mysqli->prepare("SELECT id, quantity FROM cart_items WHERE cart_id=? AND pro_id=?");
    $stmt->bind_param('ii',$cart_id,$pro_id);
    $stmt->execute();
    $res = $stmt->get_result();
    if ($row = $res->fetch_assoc()){
        $newq = $row['quantity'] + $qty;
        $u = $mysqli->prepare("UPDATE cart_items SET quantity=? WHERE id=?");
        $u->bind_param('ii',$newq,$row['id']);
        $u->execute();
    } else {
        $ins = $mysqli->prepare("INSERT INTO cart_items (cart_id,pro_id,quantity) VALUES (?,?,?)");
        $ins->bind_param('iii',$cart_id,$pro_id,$qty);
        $ins->execute();
    }
    header('Location: cart.php');
    exit;
} elseif ($action === 'update') {
    $id = (int)$_POST['id'];
    $q = max(1,(int)$_POST['qty']);
    $stmt = $mysqli->prepare("UPDATE cart_items SET quantity=? WHERE id=?");
    $stmt->bind_param('ii',$q,$id);
    $stmt->execute();
    header('Location: cart.php');
    exit;
} elseif ($action === 'remove') {
    $id = (int)$_POST['id'];
    $stmt = $mysqli->prepare("DELETE FROM cart_items WHERE id=?");
    $stmt->bind_param('i',$id);
    $stmt->execute();
    header('Location: cart.php');
    exit;
} else {
    header('Location: index.php');
    exit;
}
?>