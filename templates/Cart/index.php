<h3 class="text-center mb-4">🛒 Your Cart</h3>

<?php if (!empty($cart)): ?>
    <div class="cart-container container">
        <div class="table-responsive shadow rounded-3">
            <table class="table align-middle table-hover text-center">
                <thead class="table-dark">
                    <tr>
                        <th>Product</th>
                        <th>Price</th>
                        <th>Quantity</th>
                        <th>Total</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    $grandTotal = 0;
                    foreach ($cart as $id => $item):
                        $total = $item['price'] * $item['quantity'];
                        $grandTotal += $total;
                    ?>
                        <tr>
                            <td class="fw-semibold"><?= h($item['product_name']) ?></td>
                            <td class="text-success">$<?= number_format($item['price'],2) ?></td>
                            <td><?= $item['quantity'] ?></td>
                            <td class="fw-bold">$<?= number_format($total,2) ?></td>
                            <td>
                                <?= $this->Html->link(
                                    'Remove ❌', 
                                    ['action'=>'remove', $id], 
                                    ['class'=>'btn btn-sm btn-outline-danger rounded-pill']
                                ) ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

        <div class="d-flex justify-content-between align-items-center mt-4 p-3 bg-light rounded shadow-sm">
            <h4 class="mb-0">Grand Total: <span class="text-primary">$<?= number_format($grandTotal,2) ?></span></h4>
            <?= $this->Html->link('Checkout', ['action'=>'checkout'], ['class'=>'btn-checkout']) ?>
        </div>
    </div>

<?php else: ?>
    <div class="text-center py-5">
        <p class="lead">Your cart is empty</p>
        <?= $this->Html->link(
            'Continue Shopping 🛒', 
            ['controller'=>'Products', 'action'=>'index'], 
            ['class'=>'btn btn-outline-primary btn-lg rounded-pill']
        ) ?>
    </div>
<?php endif; ?>

<style>
    .cart-container {
        max-width: 900px;
        margin: auto;
    }
    .table th {
        font-size: 1.1rem;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }
    .table td {
        vertical-align: middle;
    }
    .btn-checkout {
        background-color: #28a745;
        padding: 0.5rem 0.8rem;
        border-radius: 4px;
        text-decoration: none;
        font-weight: bold;
        color: #fff;
    }
    .btn-checkout:hover {
        background-color: #218838;
        color: #fff;
    }
</style>
