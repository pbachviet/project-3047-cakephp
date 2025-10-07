<?php
/**
 * @var \App\View\AppView $this
 */
?>

<head>
    <?= $this->Html->charset() ?>
    <?= $this->Html->css(['normalize.min', 'milligram.min', 'fonts', 'cake', 'homepagestyle', 'cart']) ?>
    <title>Order Confirmation | Salty & Bold</title>
</head>

<div class="thankyou-page">
    <div class="thankyou-card">
        <h2>🎉 Thank You for Your Purchase!</h2>
        <p>Your order has been received and is now being processed.</p>
        <p>We’ve sent a confirmation email with your order details.</p>

        <hr>
        <div class="thankyou-summary">
            <p><strong>Order Reference:</strong> #<?= h($orderId ?? 'TEMP1234') ?></p>
            <p><strong>Total Paid:</strong> $<?= number_format($total ?? 0, 2) ?></p>
        </div>

        <?= $this->Html->link('Return to Shop', ['controller' => 'Products', 'action' => 'index'], ['class' => 'btn-return']) ?>
    </div>
</div>

<style>
    .thankyou-page {
        display: flex;
        justify-content: center;
        align-items: center;
        min-height: 70vh;
        background-color: #fafafa;
        padding: 40px 20px;
    }

    .thankyou-card {
        background: #fff;
        padding: 40px;
        border-radius: 16px;
        text-align: center;
        box-shadow: 0 4px 12px rgba(0,0,0,0.1);
        max-width: 500px;
    }

    .thankyou-card h2 {
        color: #222;
        margin-bottom: 10px;
    }

    .thankyou-summary {
        margin: 20px 0;
        text-align: left;
    }

    .btn-return {
        display: inline-block;
        background: #333;
        color: #fff;
        text-decoration: none;
        padding: 12px 24px;
        border-radius: 10px;
        transition: background 0.3s;
    }

    .btn-return:hover {
        background: #555;
    }
</style>
