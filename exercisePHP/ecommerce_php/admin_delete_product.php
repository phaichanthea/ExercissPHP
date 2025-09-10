<?php require_once 'functions.php';
if (!isset($_SESSION['admin'])){ header('Location: admin_login.php'); exit; }
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$stmt = $mysqli->prepare("DELETE FROM products WHERE pro_id=?");
$stmt->bind_param('i',$id);
$stmt->execute();
header('Location: admin_products.php');
exit;