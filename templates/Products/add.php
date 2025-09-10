<?php

/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Product $product
 * @var \Cake\Collection\CollectionInterface|string[] $categories
 */
?>
<div class="row">
    <aside class="column">
        <div class="side-nav">
            <h4 class="heading"><?= __('Actions') ?></h4>
            <?= $this->Html->link(__('List Products'), ['action' => 'index'], ['class' => 'side-nav-item']) ?>
        </div>
    </aside>
    <div class="column column-80">
        <div class="products form content">
            <?= $this->Form->create($product, ['enctype' => 'multipart/form-data']) ?>
            <fieldset>
                <legend><?= __('Add Product') ?></legend>
                <?php
                echo $this->Form->control('category_id', ['options' => $categories]);
                echo $this->Form->control('product_name', ['label' => 'Product Name']);
                echo $this->Form->control('description', ['rows' => '3']);
                echo $this->Form->control('price', ['type' => 'number', 'step' => '0.01']);
                echo $this->Form->control('product_picture', ['type' => 'file', 'label' => 'Product Picture', 'accept' => 'image/*', 'required' => false]);
                echo $this->Form->control('sales', ['type' => 'number']);
                ?>
            </fieldset>
            <?= $this->Form->button(__('Submit')) ?>
            <?= $this->Form->end() ?>
        </div>
    </div>
</div>
