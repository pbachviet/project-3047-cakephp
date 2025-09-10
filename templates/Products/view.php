<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Product $product
 */
?>

<head>
    <?= $this->Html->charset() ?>
    <?= $this->Html->css(['normalize.min', 'milligram.min', 'fonts', 'cake', 'home', 'homepagestyle', 'viewproduct']) ?>
    <?= $this->Html->script('script') ?>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200&icon_names=search" />
    <link rel="stylesheet" href="webroot/css/viewproduct.css">
</head>

<body>
    <div class="row">
        <aside class="column">
            <div class="side-nav">
                <h4 class="heading"><?= __('Actions') ?></h4>
                <?= $this->Html->link(__('Edit Product'), ['action' => 'edit', $product->product_id], ['class' => 'side-nav-item']) ?>
                <?= $this->Form->postLink(__('Delete Product'), ['action' => 'delete', $product->product_id], [
                    'confirm' => __('Are you sure you want to delete # {0}?', $product->product_id),
                    'class' => 'side-nav-item'
                ]) ?>
                <?= $this->Html->link(__('List Products'), ['action' => 'index'], ['class' => 'side-nav-item']) ?>
                <?= $this->Html->link(__('New Product'), ['action' => 'add'], ['class' => 'side-nav-item']) ?>
            </div>
        </aside>

        <div class="column column-80">
            <div class="product-view-card">
                <div class="product-header">
                    <h2><?= h($product->product_name) ?></h2>
                </div>

                <div class="product-content">
                    <div class="product-image">
                        <?= $this->Html->image(
                            $product->image_url,
                            ['alt' => $product->product_name, 'width' => '300', 'height' => '300']
                        ) ?>
                    </div>

                    <div class="product-details">
                        <p><strong>Category:</strong>
                            <?= $product->hasValue('category')
                                ? $this->Html->link($product->category->category_name, ['controller' => 'Categories', 'action' => 'view', $product->category->category_id])
                                : '—' ?>
                        </p>
                        <p><strong>Product ID:</strong> <?= $this->Number->format($product->product_id) ?></p>
                        <p><strong>Price:</strong> $<?= $this->Number->format($product->price) ?></p>
                        <p><strong>Sales:</strong> <?= $product->sales === null ? '0' : $this->Number->format($product->sales) ?></p>
                        <p><strong>Created At:</strong> <?= h($product->created_at) ?></p>
                    </div>
                </div>

                <div class="product-description">
                    <h3>Description</h3>
                    <p><?= $this->Text->autoParagraph(h($product->description)); ?></p>
                </div>
            </div>
        </div>
    </div>  
</body>