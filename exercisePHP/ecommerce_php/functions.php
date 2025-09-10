<?php
require_once 'config.php';
session_start();

function esc($s){ return htmlspecialchars($s, ENT_QUOTES, 'UTF-8'); }

function get_products(){
    global $mysqli;
    $res = $mysqli->query("SELECT * FROM products ORDER BY created_at DESC");
    return $res ? $res->fetch_all(MYSQLI_ASSOC) : [];
}

function get_product($id){
    global $mysqli;
    $stmt = $mysqli->prepare("SELECT * FROM products WHERE pro_id = ?");
    $stmt->bind_param('i',$id);
    $stmt->execute();
    $res = $stmt->get_result();
    return $res->fetch_assoc();
}

function ensure_cart($cus_id){
    global $mysqli;
    $stmt = $mysqli->prepare("SELECT cart_id FROM cart WHERE cus_id = ?");
    $stmt->bind_param('i',$cus_id);
    $stmt->execute();
    $res = $stmt->get_result();
    if ($row = $res->fetch_assoc()) return $row['cart_id'];
    $stmt = $mysqli->prepare("INSERT INTO cart (cus_id) VALUES (?)");
    $stmt->bind_param('i',$cus_id);
    $stmt->execute();
    return $mysqli->insert_id;
}

function cart_items_for($cart_id){
    global $mysqli;
    $stmt = $mysqli->prepare("SELECT ci.*, p.name, p.price, p.image FROM cart_items ci JOIN products p ON ci.pro_id = p.pro_id WHERE ci.cart_id = ?");
    $stmt->bind_param('i',$cart_id);
    $stmt->execute();
    return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
}
?>