<?php
/* components/product_card.php */
?>
<div class="card" data-name="<?= htmlspecialchars(strtolower($p['name'])) ?>">
    <img src="<?= htmlspecialchars($p['image'] ?: 'images/placeholder.jpg') ?>" alt="<?= htmlspecialchars($p['name']) ?>">

    <div class="meta">
        <div class="title"><?= htmlspecialchars($p['name']) ?></div>
        <div class="price">₹<?= number_format($p['price'], 2) ?></div>
    </div>

    <div class="desc"><?= htmlspecialchars($p['short_desc']) ?></div>

    <div class="controls">
        <button class="btn btn-outline" onclick="viewProduct(<?= (int)$p['id'] ?>)">View</button>
        <button class="btn btn-primary" onclick="addToCart(<?= (int)$p['id'] ?>)">Add to cart</button>
    </div>
</div>