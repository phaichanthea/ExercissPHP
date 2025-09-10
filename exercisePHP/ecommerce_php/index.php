<?php require_once 'header.php';
$products = get_products();
?>
<h2>Products</h2>
<div style='display:grid;grid-template-columns:repeat(auto-fill,minmax(220px,1fr));gap:1rem'>
<?php foreach($products as $p): ?>
  <div style='border:1px solid #ddd;padding:8px;border-radius:6px'>
    <h3><?= esc($p['name']) ?></h3>
    <p>Price: <?= number_format($p['price'],2) ?></p>
    <p><a href='product.php?id=<?= $p['pro_id'] ?>'>View</a></p>
  </div>
<?php endforeach; ?>
</div>
<?php require_once 'footer.php'; ?>