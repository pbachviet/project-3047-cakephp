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

    <!-- Stripe SDK -->
    <script src="https://js.stripe.com/v3/"></script>
</head>

<div class="checkout-page">
    <h2>Checkout</h2>

    <?php
    $cart = $this->request->getSession()->read('Cart') ?? [];
    $subtotal = array_reduce($cart, fn($sum, $item) => $sum + ($item['price'] * $item['quantity']), 0);
    $tax = $subtotal * 0.08; // 8% tax
    $grandTotal = $subtotal + $tax;
    ?>

    <?php if (!empty($cart)): ?>
        <div class="checkout-container">
            <!-- Order Summary -->
            <div class="order-summary card">
                <h3>Your Order</h3>
                <ul class="order-items">
                    <?php foreach ($cart as $id => $item): ?>
                        <?php $itemSubtotal = $item['price'] * $item['quantity']; ?>
                        <li class="order-item">
                            <div>
                                <strong><?= h($item['product_name']) ?></strong><br>
                                Quantity: <?= $item['quantity'] ?>
                            </div>
                            <div>
                                $<?= number_format($itemSubtotal, 2) ?>
                            </div>
                        </li>
                    <?php endforeach; ?>
                </ul>
                <hr>
                <p>Subtotal: $<?= number_format($subtotal, 2) ?></p>
                <p>Tax (8%): $<?= number_format($tax, 2) ?></p>
                <p class="order-total"><strong>Grand Total: $<?= number_format($grandTotal, 2) ?></strong></p>
                <p class="small-text">All prices include GST. Shipping calculated at checkout.</p>
            </div>

            <!-- Checkout Form -->
            <div class="checkout-form card">
                <h3>Billing & Shipping Details</h3>
                <?= $this->Form->create(null, ['url' => ['action' => 'processCheckout'], 'class' => 'checkout-form-content']) ?>

                    <!-- Hidden input to pass grand total -->
                    <input type="hidden" name="total" value="<?= number_format($grandTotal, 2) ?>">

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
                    ], ['required' => true, 'empty' => 'Select Payment Method', 'id' => 'payment_method']) ?>

                    <!-- Stripe Card Input -->
                    <div id="stripe-card-element" style="margin-top: 15px; display:none;"></div>
                    <div id="stripe-errors" role="alert" style="color:red; margin-top:10px;"></div>

                    <!-- Checkout Actions -->
                    <div class="checkout-actions-wrapper">
                        <div class="checkout-actions">
                            <?= $this->Html->link('← Back to Cart', ['controller' => 'Cart', 'action' => 'index'], ['class' => 'btn-back']) ?>
                            <?= $this->Form->button('Confirm Order →', ['class' => 'btn-checkout-confirm']) ?>
                        </div>
                    </div>

                    <!-- PayPal Section -->
                    <div id="paypal-container" style="margin-top:40px; display:none;">
                        <div id="paypal-button-container"></div>
                    </div>
                    
                    <!-- Bank Transfer Section -->
                    <div id="bank-transfer-info" style="margin-top:40px; display:none;">
                        <h4>Bank Transfer Instructions</h4>
                        <p>Please transfer the total amount to the following account:</p>
                        <ul>
                            <li>Bank: Commonwealth Bank</li>
                            <li>Account Name: Salty & Bold Pty Ltd</li>
                            <li>BSB: 123-456</li>
                            <li>Account Number: 98765432</li>
                        </ul>
                        <p>Use your full name as the reference. <strong>Your order will be confirmed once we receive the payment.</strong></p>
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
        const paymentSelect = document.getElementById('payment_method');
        const stripeContainer = document.getElementById('stripe-card-element');
        const paypalContainer = document.getElementById('paypal-container');
        const bankInfo = document.getElementById('bank-transfer-info');
        const stripeErrors = document.getElementById('stripe-errors');

        // Initialize Stripe
        const stripe = Stripe('pk_test_51SFapwL4CKKceT3ox4Y0MAn2cm3y76XGC9StqHbkjnoOoNaAl9twrs8zZrCeEKK9lkAdPsKNVvoSa3G7JxiclNq800qAGMHu87');
        const elements = stripe.elements();
        const card = elements.create('card');
        card.mount('#stripe-card-element');

        // Show/hide payment sections
        paymentSelect.addEventListener('change', () => {
            const val = paymentSelect.value;
            stripeContainer.style.display = val === 'credit_card' ? 'block' : 'none';
            paypalContainer.style.display = val === 'paypal' ? 'block' : 'none';
            bankInfo.style.display = val === 'bank_transfer' ? 'block' : 'none';
            stripeErrors.textContent = '';
        });

        // Helper function: submit form to processCheckout
        function submitCheckout(additionalData = {}) {
            for (const key in additionalData) {
                let input = document.createElement('input');
                input.type = 'hidden';
                input.name = key;
                input.value = additionalData[key];
                form.appendChild(input);
            }
            form.submit();
        }

        // Form submission
        form.addEventListener('submit', async function(e) {
            e.preventDefault();

            // Validate required fields
            const requiredFields = form.querySelectorAll('[required]');
            for (const field of requiredFields) {
                if (!field.value.trim()) {
                    alert('Please fill in all required fields.');
                    return false;
                }
            }

            const method = paymentSelect.value;
            if (!method) {
                alert('Please select a payment method.');
                return false;
            }

            if (method === 'credit_card') {
                // Stripe payment
                const { paymentMethod, error } = await stripe.createPaymentMethod({
                    type: 'card',
                    card: card,
                    billing_details: {
                        name: form.full_name.value,
                        email: form.email.value
                    }
                });

                if (error) {
                    stripeErrors.textContent = error.message;
                    return false;
                }

                // Submit form with Stripe payment method ID
                submitCheckout({ stripePaymentMethodId: paymentMethod.id, payment_method: 'credit_card' });

            } else if (method === 'paypal') {
                // PayPal buttons already handle redirect, we just need server call
                // Trigger PayPal flow
            } else if (method === 'bank_transfer') {
                // Submit form for bank transfer
                submitCheckout({ payment_method: 'bank_transfer' });
            }
        });

        // Initialize PayPal Buttons
        paypal.Buttons({
            style: { layout: 'vertical', color: 'gold', shape: 'rect', label: 'paypal' },
            createOrder: function(data, actions) {
                return actions.order.create({
                    purchase_units: [{ amount: { value: '<?= number_format($grandTotal,2) ?>' } }]
                });
            },
            onApprove: function(data, actions) {
                return actions.order.capture().then(function(details) {
                    alert('Payment completed by ' + details.payer.name.given_name);
                    // Submit to server after PayPal payment success
                    submitCheckout({ paypalOrderId: data.orderID, payment_method: 'paypal' });
                });
            },
            onError: function(err) {
                console.error('PayPal error:', err);
                alert('Something went wrong with PayPal payment.');
            }
        }).render('#paypal-button-container');
    });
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
