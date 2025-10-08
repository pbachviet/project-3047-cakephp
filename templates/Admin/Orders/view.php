<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Order $order
 */
$this->assign('title', 'View Order: ' . h($order->order_number));
?>

<h2>Order <?= h($order->order_number) ?></h2>

<p><strong>Customer:</strong> <?= h($order->full_name) ?></p>
<p><strong>Email:</strong> <?= h($order->email) ?></p>
<p><strong>Address:</strong> <?= h($order->address) ?>, <?= h($order->city) ?>, <?= h($order->postcode) ?></p>
<p><strong>Payment Method:</strong> <?= h($order->payment_method) ?></p>
<p><strong>Total:</strong> $<?= number_format($order->total, 2) ?></p>

<h3>Items</h3>
<table>
    <thead>
        <tr>
            <th>Product</th>
            <th>Price</th>
            <th>Quantity</th>
            <th>Subtotal</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($order->order_items as $item): ?>
        <tr>
            <td><?= h($item->product_name) ?></td>
            <td>$<?= number_format($item->price, 2) ?></td>
            <td><?= h($item->quantity) ?></td>
            <td>$<?= number_format($item->price * $item->quantity, 2) ?></td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>

<p><?= $this->Html->link('Back to Orders', ['action' => 'index'], ['class' => 'btn']) ?></p>
