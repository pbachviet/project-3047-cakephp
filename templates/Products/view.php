<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Product $product
 */
?>

<div class="product-view-container">
    <h2><?= h($product->product_name) ?></h2>

    <div class="product-detail">
        <div class="product-detail-image">
            <?= $this->Html->image($product->image_url, [
                'alt' => $product->product_name,
                'width' => '300',
                'height' => '300'
            ]) ?>
        </div>

        <div class="product-detail-info">
            <p><strong>Price:</strong> $<?= $this->Number->format($product->price) ?></p>
            <p><strong>Category:</strong>
                <?= $product->hasValue('category') ? h($product->category->category_name) : '—' ?>
            </p>
            <p><strong>Description:</strong> <?= h($product->description ?? 'No description available.') ?></p>
            <p><strong>Created At:</strong> <?= h($product->created_at) ?></p>
        </div>
    </div>

    <div class="product-detail-actions">
        <?= $this->Html->link('Add To Cart',
            ['action' => 'addToCart', $product->product_id],
            ['class' => 'btn-add-to-cart']) ?>
        <?= $this->Html->link('Back to Products',
            ['action' => 'index'],
            ['class' => 'btn-back']) ?>
    </div>
</div>



<style>
    .product-view-container {
        max-width: 900px;
        margin: 30px auto;
        padding: 25px 30px;
        background-color: #fff;
        border-radius: 10px;
        box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        font-family: 'Arial', sans-serif;
        font-size: 16px;
        line-height: 1.6;
        color: #333;
    }

    .product-view-container h2 {
        text-align: center;
        margin-bottom: 30px;
        font-size: 2.2rem;
        font-weight: 700;
        color: #222;
    }

    .product-detail {
        display: flex;
        gap: 30px;
        flex-wrap: wrap;
    }

    .product-detail-image {
        flex: 1 1 300px;
        text-align: center;
    }

    .product-detail-image img {
        border-radius: 10px;
        max-width: 100%;
        height: auto;
        object-fit: cover;
    }

    .product-detail-info {
        flex: 2 1 400px;
        display: flex;
        flex-direction: column;
        gap: 15px;
    }

    .product-detail-info p {
        margin: 0;
        font-size: 1rem;
        color: #555;
    }

    .product-detail-info strong {
        color: #222;
        font-weight: 600;
    }

    .product-detail-actions {
        margin-top: 30px;
        display: flex;
        gap: 15px;
        justify-content: center;
    }

    .product-detail-actions .btn-add-to-cart,
    .product-detail-actions .btn-back {
        padding: 12px 28px;
        border: none;
        border-radius: 5px;
        text-decoration: none;
        color: #fff;
        cursor: pointer;
        font-size: 1rem;
        transition: background-color 0.3s ease;
    }

    .product-detail-actions .btn-add-to-cart {
        background-color: #e38b18;
    }

    .product-detail-actions .btn-add-to-cart:hover {
        background-color: #218838;
    }

    .product-detail-actions .btn-back {
        background-color: #007bff;
    }

    .product-detail-actions .btn-back:hover {
        background-color: #0069d9;
    }

/*11*/
</style>
