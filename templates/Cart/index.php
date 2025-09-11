<h3>Your Cart</h3>

<?php if (!empty($cart)): ?>
    <div class="cart-container">
        <table>
            <thead>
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
                        <td><?= h($item['product_name']) ?></td>
                        <td>$<?= $item['price'] ?></td>
                        <td><?= $item['quantity'] ?></td>
                        <td>$<?= number_format($total,2) ?></td>
                        <td>
                            <?= $this->Html->link('Remove', ['action'=>'remove', $id]) ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>

    <h4>Grand Total: $<?= number_format($grandTotal,2) ?></h4>
    <?= $this->Html->link('Checkout', ['action'=>'checkout'], ['class'=>'btn-checkout']) ?>

<?php else: ?>
    <p>Your cart is empty.</p>
<?php endif; ?>

<style>
   table {
        width: 100%;
        border-collapse: collapse;
        background: #fff;
        box-shadow: 0 4px 10px rgba(0,0,0,0.1);
        border-radius: 8px;
        overflow: hidden;
        margin: 20px auto; 
    }

    thead {
        background: #b87447;
        color: white;
    }
    
    th, td {
        padding: 12px 15px;
        text-align: left;
        border: 1px solid #ddd;
    }

    .cart-container {
        padding: 0 20px;  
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