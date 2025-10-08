<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Product $product
 */
?>

<div class="product-view-container">

    <!-- Flash message -->
    <?= $this->Flash->render() ?>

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
                <!-- Add To Cart button -->
                <?= $this->Form->create(null, [
                    'url' => [
                        'controller' => 'Cart',
                        'action' => 'add',
                        $product->product_id
                    ],
                    'type' => 'post',
                ]) ?>
                    <?= $this->Form->button('Add To Cart', [
                        'class' => 'btn-add-to-cart'
                    ]) ?>
                <?= $this->Form->end() ?>

                <!-- Back to Products -->
                <?= $this->Html->link('Back to Products', [
                    'controller' => 'Products', 'action' => 'index'
                ], ['class' => 'btn-back']) ?>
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
    gap: 15px;
    flex-wrap: wrap;
    margin-top: 15px;
    align-items: stretch;
}

/* Perfect button wrapper solution */
.button-wrapper {
    display: flex;
    align-items: stretch;
}

/* Reset all form defaults that could affect alignment */
.form-button-wrapper,
.product-actions form {
    display: flex;
    margin: 0;
    padding: 0;
    height: 100%;
}

/* Enhanced Button Styles - Perfect alignment guaranteed */
.product-actions .btn-add-to-cart,
.product-actions .btn-back {
    padding: 12px 24px;
    border: none;
    border-radius: 8px;
    text-decoration: none;
    color: #fff;
    cursor: pointer;
    font-size: 0.95rem;
    font-weight: 600;
    transition: all 0.3s ease;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    position: relative;
    overflow: hidden;
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
    text-align: center;
    min-width: 140px;
    height: 44px;
    box-sizing: border-box;
    font-family: 'Poppins', sans-serif;
    line-height: 1;
    flex-shrink: 0;
}

/* Add To Cart button */
.btn-add-to-cart {
    background: linear-gradient(135deg, #FF6B6B, #FF8E53);
    box-shadow: 0 4px 12px rgba(255, 107, 107, 0.3);
    /* Reset browser defaults */
    appearance: none;
    -webkit-appearance: none;
    margin: 0;
}

.btn-add-to-cart:hover {
    background: linear-gradient(135deg, #FF8E53, #FF6B6B);
    transform: translateY(-2px);
    box-shadow: 0 6px 18px rgba(255, 107, 107, 0.4);
}

.btn-add-to-cart:active {
    transform: translateY(0);
}

.btn-add-to-cart::before {
    content: "🛒";
    font-size: 1em;
    transition: transform 0.3s ease;
}

.btn-add-to-cart:hover::before {
    transform: translateX(2px) scale(1.1);
}

/* Back button */
.btn-back {
    background: linear-gradient(135deg, #4A6CF7, #6A82FB);
    box-shadow: 0 4px 12px rgba(74, 108, 247, 0.3);
    display: flex;
    align-items: center;
    justify-content: center;
}

.btn-back:hover {
    background: linear-gradient(135deg, #6A82FB, #4A6CF7);
    transform: translateY(-2px);
    box-shadow: 0 6px 18px rgba(74, 108, 247, 0.4);
}

.btn-back:active {
    transform: translateY(0);
}

.btn-back::before {
    content: "←";
    font-size: 1em;
    transition: transform 0.3s ease;
}

.btn-back:hover::before {
    transform: translateX(-2px) scale(1.1);
}

/* Ripple effect for buttons */
.btn-add-to-cart::after,
.btn-back::after {
    content: '';
    position: absolute;
    top: 50%;
    left: 50%;
    width: 5px;
    height: 5px;
    background: rgba(255, 255, 255, 0.5);
    opacity: 0;
    border-radius: 100%;
    transform: scale(1, 1) translate(-50%);
    transform-origin: 50% 50%;
}

.btn-add-to-cart:focus:not(:active)::after,
.btn-back:focus:not(:active)::after {
    animation: ripple 1s ease-out;
}

@keyframes ripple {
    0% {
        transform: scale(0, 0);
        opacity: 0.5;
    }
    100% {
        transform: scale(20, 20);
        opacity: 0;
    }
}

/* Responsive */
@media (max-width: 768px) {
    .product-card {
        flex-direction: column;
    }
    .product-info {
        padding: 30px 20px;
    }
    
    .product-actions {
        flex-direction: column;
        gap: 12px;
    }
    
    .button-wrapper {
        width: 100%;
    }
    
    .product-actions .btn-add-to-cart,
    .product-actions .btn-back {
        width: 100%;
        min-width: auto;
    }
}
</style>    