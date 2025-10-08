<h1>Thank you, <?= h($name) ?>!</h1>

<p>Your order <strong><?= h($orderNumber) ?></strong> has been successfully placed.</p>

<p><strong>Total:</strong> $<?= number_format($total, 2) ?></p>

<h3>Order Items:</h3>
<ul>
<?php foreach ($cart as $item): ?>
    <li>
        <?= h($item['product_name']) ?> 
        - Quantity: <?= h($item['quantity']) ?> 
        - Price: $<?= number_format($item['price'], 2) ?>
    </li>
<?php endforeach; ?>
</ul>

<p>We will notify you once your items are shipped.</p>

<p>Thank you for shopping with <strong>Salty & Bold</strong>!</p>
