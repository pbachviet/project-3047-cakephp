<?php

/**
 * @var \App\View\AppView $this
 * @var iterable<\App\Model\Entity\Product> $products
 */
?>

<head>
    <?= $this->Html->charset() ?>
    <?= $this->Html->css(['normalize.min', 'milligram.min', 'fonts', 'cake', 'home', 'homepagestyle', 'productlist', 'cart']) ?>
    <?= $this->Html->script('script') ?>
    <title>Salty & Bold</title>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200&icon_names=search" />
</head>

<div class="products-index-content">
    <h3>Products</h3>

    <!-- Cart Icon -->
    <div class="cart-button-container">
        <button id="cart-toggle" class="cart-icon-button">
            CART
            <i class="fa fa-shopping-cart"></i>
            <span class="cart-count"><?= count($this->request->getSession()->read('Cart') ?? []) ?></span>
        </button>
    </div>


    <div class="card-container">
        <?php foreach ($products as $product): ?>
            <div class="product-card" data-url="<?= $this->Url->build(['controller' => 'Products', 'action' => 'view', $product->product_id]) ?>">
                <div class="product-image">
                    <?= $this->Html->image(
                        $product->image_url,
                        ['alt' => $product->product_name, 'width' => '200', 'height' => '200']
                    ) ?>
                </div>
                <div class="product-info">
                    <h4><?= h($product->product_name) ?></h4>
                    <p><strong>Category:</strong>
                        <?= $product->hasValue('category')
                            ? $this->Html->link(
                                $product->category->category_name,
                                ['controller' => 'Categories', 'action' => 'view', $product->category->category_id]
                            )
                            : '—' ?>
                    </p>
                    <p><strong>Price:</strong> $<?= $this->Number->format($product->price) ?></p>
                    <p><strong>Sales:</strong> <?= $product->sales === null ? '0' : $this->Number->format($product->sales) ?></p>
                    <p><small>Added: <?= h($product->created_at) ?></small></p>
                </div>
                <div class="product-actions">
                    <?= $this->Html->link(
                        'Add To Cart',
                        ['controller' => 'Products', 'action' => 'addToCart', $product->product_id],
                        ['class' => 'btn-add-to-cart']
                    ) ?>
                </div>
            </div>
        <?php endforeach; ?>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            document.querySelectorAll('.product-card').forEach(card => {
                card.addEventListener('click', function(e) {
                    if (e.target.closest('a') || e.target.closest('button')) return;
                    const url = card.dataset.url;
                    if (url) {
                        window.location.href = url;
                    }
                });
            });
        });
    </script>



    <div id="cart-sidebar" class="cart-sidebar">
        <div class="cart-header">
            <h3>Your Cart</h3>
            <button id="cart-close">&times;</button>
        </div>
        <div class="cart-content">
            <?php
            $cart = $this->request->getSession()->read('Cart') ?? [];
            if (!empty($cart)):
            ?>
                <ul>
                    <?php foreach ($cart as $id => $item): ?>
                        <li>
                            <?= h($item['product_name']) ?> x<?= $item['quantity'] ?>
                            - $<?= number_format($item['price'] * $item['quantity'],2) ?>
                        </li>
                    <?php endforeach; ?>
                </ul>
                <div class="cart-actions">
                    <?= $this->Html->link('View Cart', ['controller'=>'Cart','action'=>'index'], ['class'=>'btn-view-cart']) ?>
                    <?= $this->Html->link('Checkout', ['controller'=>'Cart','action'=>'checkout'], ['class'=>'btn-checkout']) ?>
                </div>
            <?php else: ?>
                <p>Your cart is empty.</p>
            <?php endif; ?>
        </div>
    </div>

    <div class="paginator">
        <ul class="pagination">
            <?= $this->Paginator->first('<< ' . __('first')) ?>
            <?= $this->Paginator->prev('< ' . __('previous')) ?>
            <?= $this->Paginator->numbers() ?>
            <?= $this->Paginator->next(__('next') . ' >') ?>
            <?= $this->Paginator->last(__('last') . ' >>') ?>
        </ul>
        <p><?= $this->Paginator->counter(__('Page {{page}} of {{pages}}, showing {{current}} record(s) out of {{count}} total')) ?></p>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const toggleButton = document.getElementById('cart-toggle');
        const sidebar = document.getElementById('cart-sidebar');
        const closeButton = document.getElementById('cart-close');

        toggleButton.addEventListener('click', () => {
            sidebar.classList.add('active');
        });

        closeButton.addEventListener('click', () => {
            sidebar.classList.remove('active');
        });

        document.addEventListener('click', (e) => {
            if (!sidebar.contains(e.target) && !toggleButton.contains(e.target)) {
                sidebar.classList.remove('active');
            }
        });
    });
</script>
