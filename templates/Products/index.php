<?php

/**
 * @var \App\View\AppView $this
 * @var iterable<\App\Model\Entity\Product> $products
 */
?>

<head>
    <?= $this->Html->charset() ?>
    <?= $this->Html->css(['normalize.min', 'milligram.min', 'fonts', 'cake', 'home', 'homepagestyle', 'productlist']) ?>
    <?= $this->Html->script('script') ?>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200&icon_names=search" />
    <link rel="stylesheet" href="webroot/css/productlist.css">
</head>

<div class="products-index-content">
    <?= $this->Html->link(__('New Product'), ['action' => 'add'], ['class' => 'btn-new-product']) ?>
    <h3><?= __('Products') ?></h3>
    <div class="card-container">
        <?php foreach ($products as $product): ?>
            <div class="product-card">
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
                            ? $this->Html->link($product->category->category_name,
                                ['controller' => 'Categories', 'action' => 'view', $product->category->category_id])
                            : '—' ?>
                    </p>
                    <p><strong>Price:</strong> $<?= $this->Number->format($product->price) ?></p>
                    <p><strong>Sales:</strong> <?= $product->sales === null ? '0' : $this->Number->format($product->sales) ?></p>
                    <p><small>Added: <?= h($product->created_at) ?></small></p>
                </div>
                <div class="product-actions">
                    <?= $this->Html->link(__('View'), ['action' => 'view', $product->product_id], ['class' => 'btn']) ?>
                    <?= $this->Html->link(__('Edit'), ['action' => 'edit', $product->product_id], ['class' => 'btn']) ?>
                    <?= $this->Form->postLink(
                        __('Delete'),
                        ['action' => 'delete', $product->product_id],
                        [
                            'class' => 'btn delete',
                            'confirm' => __('Are you sure you want to delete # {0}?', $product->product_id),
                        ]
                    ) ?>
                </div>
            </div>
        <?php endforeach; ?>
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
