<?php
/**
 * @var \App\View\AppView $this
 */
?>

<head>
    <?= $this->Html->charset() ?>
    <?= $this->Html->css(['normalize.min', 'milligram.min', 'fonts', 'cake', 'homepagestyle', 'cart']) ?>
    <title>Checkout | Salty & Bold</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <!-- PayPal SDK -->
    <script src="https://www.paypal.com/sdk/js?client-id=AeRij1FnzYG0462GN8e4jsSkvBfrzhsnagSwRBdZ3Jfsbf-ptA1tJd8bTLD8cPmhv_e48XpCstvFDlk-&currency=AUD"></script>
</head>

<div class="checkout-page">
    <h2>Checkout</h2>

    <?php
    $cart = $this->request->getSession()->read('Cart') ?? [];
    $total = 0;
    ?>

    <?php if (!empty($cart)): ?>
        <div class="checkout-container">
            <!-- Order Summary -->
            <div class="order-summary card">
                <h3>Your Order</h3>
                <ul class="order-items">
                    <?php foreach ($cart as $id => $item): ?>
                        <?php $subtotal = $item['price'] * $item['quantity']; ?>
                        <?php $total += $subtotal; ?>
                        <li class="order-item">
                            <div>
                                <strong><?= h($item['product_name']) ?></strong><br>
                                Quantity: <?= $item['quantity'] ?>
                            </div>
                            <div>
                                $<?= number_format($subtotal, 2) ?>
                            </div>
                        </li>
                    <?php endforeach; ?>
                </ul>
                <hr>
                <p class="order-total"><strong>Total: $<?= number_format($total, 2) ?></strong></p>
                <p class="small-text">All prices include GST. Shipping calculated at checkout.</p>
            </div>

            <!-- Checkout Form -->
            <div class="checkout-form card">
                <h3>Billing & Shipping Details</h3>
                <?= $this->Form->create(null, ['url' => ['action' => 'processCheckout'], 'class' => 'checkout-form-content']) ?>
                    <label for="full_name">Full Name</label>
                    <?= $this->Form->control('full_name', ['label' => false, 'required' => true, 'placeholder' => 'John Doe']) ?>

                    <label for="email">Email</label>
                    <?= $this->Form->control('email', ['type' => 'email', 'label' => false, 'required' => true, 'placeholder' => 'john@example.com']) ?>

                    <label for="address">Shipping Address</label>
                    <?= $this->Form->control('address', ['label' => false, 'required' => true, 'placeholder' => '123 Main Street, Melbourne VIC']) ?>

                    <label for="city">City</label>
                    <?= $this->Form->control('city', ['label' => false, 'required' => true]) ?>

                    <label for="postcode">Postcode</label>
                    <?= $this->Form->control('postcode', ['label' => false, 'required' => true]) ?>

                    <label for="payment_method">Payment Method</label>
                    <?= $this->Form->select('payment_method', [
                        'credit_card' => 'Credit Card',
                        'paypal' => 'PayPal',
                        'bank_transfer' => 'Bank Transfer'
                    ], ['required' => true, 'empty' => 'Select Payment Method']) ?>

                    <!-- Checkout Actions -->
                    <div class="checkout-actions-wrapper">
                        <div class="checkout-actions">
                            <?= $this->Html->link('← Back to Cart', ['controller' => 'Cart', 'action' => 'index'], ['class' => 'btn-back']) ?>
                            <?= $this->Form->button('Confirm Order →', ['class' => 'btn-checkout-confirm']) ?>
                        </div>
                    </div>

                    <!-- PayPal Section -->
                    <div class="paypal-container">
                        <h4>Or Pay Securely with PayPal</h4>
                        <div id="paypal-button-container"></div>
                    </div>

                <?= $this->Form->end() ?>
            </div>
        </div>
    <?php else: ?>
        <div class="empty-cart-message">
            <p>Your cart is empty. Please add products before checking out.</p>
            <?= $this->Html->link('Browse Products', ['controller' => 'Products', 'action' => 'index'], ['class' => 'btn-view-cart']) ?>
        </div>
    <?php endif; ?>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const form = document.querySelector('.checkout-form-content');
        form?.addEventListener('submit', function(e) {
            const requiredFields = form.querySelectorAll('[required]');
            for (const field of requiredFields) {
                if (!field.value.trim()) {
                    alert('Please fill in all required fields before confirming your order.');
                    e.preventDefault();
                    return false;
                }
            }
        });
    });

    paypal.Buttons({
        style: { layout: 'vertical', color: 'gold', shape: 'rect', label: 'paypal' },

        // Create an order
        createOrder: function(data, actions) {
            return actions.order.create({
                purchase_units: [{
                    amount: { value: '<?= number_format($total, 2) ?>' }
                }]
            });
        },

        // Capture funds after approval
        onApprove: function(data, actions) {
            return actions.order.capture().then(function(details) {
                alert('Payment completed by ' + details.payer.name.given_name);
                document.querySelector('.checkout-form-content').submit();
            });
        },

        onError: function(err) {
            console.error('PayPal error:', err);
            alert('Something went wrong with PayPal payment.');
        }
    }).render('#paypal-button-container');
</script>

<style>
    .checkout-page {
        max-width: 1000px;
        margin: 40px auto;
        padding: 0 20px;
    }

    .checkout-page h2 {
        text-align: center;
        margin-bottom: 30px;
    }

    .checkout-container {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 30px;
    }

    .card {
        background: #fff;
        border-radius: 12px;
        box-shadow: 0 4px 8px rgba(0,0,0,0.1);
        padding: 20px;
    }

    .order-summary ul {
        list-style: none;
        padding: 0;
    }

    .order-item {
        display: flex;
        justify-content: space-between;
        border-bottom: 1px solid #eee;
        padding: 10px 0;
    }

    .order-total {
        text-align: right;
        font-size: 1.2em;
        color: #333;
    }

    .checkout-form label {
        margin-top: 10px;
        display: block;
        font-weight: 600;
    }

    /* Buttons Wrapper */
    .checkout-actions-wrapper {
        margin-top: 40px;
        margin-bottom: 50px;
    }

    .checkout-actions {
        display: flex;
        justify-content: center;
        gap: 24px;
        flex-wrap: wrap;
    }

    /* Back Button */
    .btn-back {
        background: #f0f4f8;
        color: #333;
        border: 2px solid #d0d7de;
        padding: 16px 32px;
        border-radius: 12px;
        text-decoration: none;
        font-weight: 700;
        font-size: 1.1rem;
        transition: all 0.3s ease;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        line-height: 1;
        height: 52px;
    }

    .btn-back:hover {
        background: #e9eff5;
        border-color: #b6bec8;
        transform: translateY(-2px);
        box-shadow: 0 4px 8px rgba(0,0,0,0.08);
    }

    /* Confirm Button */
    .btn-checkout-confirm {
        background: linear-gradient(135deg, #28a745, #20c997);
        color: white;
        border: none;
        padding: 16px 32px;
        border-radius: 12px;
        font-weight: 700;
        font-size: 1.1rem;
        cursor: pointer;
        transition: all 0.3s ease;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        line-height: 1;
        height: 52px;
    }

    .btn-checkout-confirm:hover {
        background: linear-gradient(135deg, #218838, #1e9e8a);
        transform: translateY(-2px);
        box-shadow: 0 6px 12px rgba(40, 167, 69, 0.3);
    }

    /* PayPal Section */
    .paypal-container {
        text-align: center;
        margin-top: 40px;
        padding-top: 25px;
        border-top: 1px solid #eee;
    }

    .paypal-container h4 {
        margin-bottom: 18px;
        color: #333;
        font-weight: 600;
        font-size: 1.1rem;
    }

    /* Mobile responsiveness */
    @media screen and (max-width: 768px) {
        .checkout-container {
            grid-template-columns: 1fr;
        }
    }

    @media screen and (max-width: 600px) {
        .checkout-actions {
            flex-direction: column;
            align-items: stretch;
        }

        .btn-back, .btn-checkout-confirm {
            width: 100%;
        }
    }

    .empty-cart-message {
        text-align: center;
        margin-top: 80px;
    }
</style>
