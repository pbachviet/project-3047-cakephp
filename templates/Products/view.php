<?php
/**
 * @var \App\View\AppView $this
 * @var iterable<\App\Model\Entity\Product> $products
 */
?>

<div class="product-view-container">
    <div class="product-card">
        <div class="product-image">
            <?= $this->Html->image($product->image_url, [
                'alt' => $product->product_name
            ]) ?>
        </div>
        <div class="product-info">
            <h2><?= h($product->product_name) ?></h2>
            <p class="price">$<?= $this->Number->format($product->price) ?></p>
            <p class="category"><strong>Category:</strong>
                <?= $product->hasValue('category') ? h($product->category->category_name) : '—' ?>
            </p>
            <p class="description"><?= h($product->description ?? 'No description available.') ?></p>
            <div class="product-actions">
                <?= $this->Html->link('Add To Cart',
                    ['action' => 'addToCart', $product->product_id],
                    ['class' => 'btn-add-to-cart']) ?>
                <?= $this->Html->link('Back to Products',
                    ['action' => 'index'],
                    ['class' => 'btn-back']) ?>
            </div>
        </div>
    </div>
</div>

<style>
    .product-view-container {
        max-width: 1000px;
        margin: 40px auto;
        padding: 0 20px;
        font-family: 'Poppins', sans-serif;
    }

    .product-card {
        display: flex;
        flex-wrap: wrap;
        background: linear-gradient(135deg, #fff, #fefefe);
        border-radius: 15px;
        box-shadow: 0 15px 40px rgba(0,0,0,0.15);
        overflow: hidden;
        transition: transform 0.3s ease, box-shadow 0.3s ease;
    }

    .product-image {
        flex: 1 1 350px;
        min-width: 300px;
        overflow: hidden;
        position: relative;
    }

    .product-image img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform 0.5s ease;
    }

    .product-info {
        flex: 1 1 500px;
        padding: 40px 30px; 
        display: flex;
        flex-direction: column;
        justify-content: center;
        gap: 15px;
        text-align: left;
    }

    .product-info h2,
    .product-info .price,
    .product-info .category,
    .product-info .description {
        margin: 0;      
        padding: 0;    
    }

    .product-info .category {
        font-size: 1.1rem;
        color: #666;
        display: flex;
        gap: 5px;       
        align-items: center;
    }

    .product-info .category strong {
        margin: 0;
        padding: 0;
        font-weight: 600; 
    }

    .product-info .description {
        font-size: 1rem;
        color: #555;
        line-height: 1.6;
        margin-bottom: 25px;
    }

    .product-actions {
        display: flex;
        gap: 20px;
        flex-wrap: wrap;
    }

    .product-actions .btn-add-to-cart,
    .product-actions .btn-back {
        padding: 12px 28px;
        border: none;
        border-radius: 50px;
        text-decoration: none;
        color: #fff;
        cursor: pointer;
        font-size: 1rem;
        font-weight: 600;
        transition: all 0.3s ease;
    }

    .btn-add-to-cart {
        background: linear-gradient(135deg, #e38b18, #f5c236);
    }

    .btn-add-to-cart:hover {
        background: linear-gradient(135deg, #f5c236, #e38b18);
        transform: translateY(-2px);
    }

    .btn-back {
        background: #007bff;
    }

    .btn-back:hover {
        background: #0056b3;
        transform: translateY(-2px);
    }

    /* Responsive */
    @media (max-width: 768px) {
        .product-card {
            flex-direction: column;
        }
        .product-info {
            padding: 30px 20px;
        }
    }
</style>
