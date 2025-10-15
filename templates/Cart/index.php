<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Your Shopping Cart</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        .cart-page {
            font-family: 'Segoe UI', system-ui, -apple-system, sans-serif;
            background-color: #f8f9fa;
            color: #2c3e50;
            line-height: 1.6;
            padding: 20px 0;
            min-height: calc(100vh - 160px);
        }
        
        .cart-container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 15px;
        }
        
        .cart-header {
            text-align: center;
            margin-bottom: 2rem;
        }
        
        .cart-header h3 {
            font-weight: 600;
            color: #e67e22;
            margin-bottom: 0.5rem;
            font-size: 1.8rem;
        }
        
        .cart-header p {
            color: #7f8c8d;
            font-size: 1rem;
        }
        
        .cart-card {
            background-color: white;
            border-radius: 8px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
            overflow: hidden;
            margin-bottom: 2rem;
            border: 1px solid #e9ecef;
        }
        
        .cart-table {
            width: 100%;
            border-collapse: collapse;
            margin: 0;
        }
        
        .cart-table thead {
            background-color: #e67e22;
            color: white;
        }
        
        .cart-table th {
            padding: 1.2rem 1rem;
            font-weight: 600;
            text-transform: uppercase;
            font-size: 0.85rem;
            letter-spacing: 0.5px;
        }
        
        .cart-table td {
            padding: 1.5rem 1rem;
            vertical-align: middle;
            border-bottom: 1px solid #e9ecef;
        }
        
        .cart-table tbody tr:last-child td {
            border-bottom: none;
        }
        
        .cart-table tbody tr:hover {
            background-color: rgba(230, 126, 34, 0.03);
        }
        
        .product-name {
            font-weight: 600;
            color: #2c3e50;
        }
        
        .product-price {
            color: #e67e22;
            font-weight: 600;
        }
        
        .quantity-input {
            width: 80px;
            text-align: center;
            border: 1px solid #e9ecef;
            border-radius: 4px;
            padding: 0.5rem;
            font-weight: 500;
            display: block;
            margin: 0 auto;
        }
        
        .quantity-input:focus {
            border-color: #e67e22;
            outline: none;
            box-shadow: 0 0 0 2px rgba(230, 126, 34, 0.1);
        }
        
        .item-total {
            font-weight: 700;
            color: #2c3e50;
        }
        
        .remove-btn {
            background-color: transparent;
            border: 1px solid #e74c3c;
            color: #e74c3c;
            border-radius: 4px;
            padding: 0.5rem 1rem;
            font-size: 0.85rem;
            text-decoration: none;
            display: inline-block;
            transition: all 0.3s ease;
            cursor: pointer;
        }
        
        .remove-btn:hover {
            background-color: #e74c3c;
            color: white;
        }
        
        .cart-summary {
            background-color: white;
            border-radius: 8px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
            padding: 2rem;
            border: 1px solid #e9ecef;
            margin-bottom: 20px;
        }
        
        .summary-row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 1rem;
            padding-bottom: 1rem;
            border-bottom: 1px solid #e9ecef;
        }
        
        .grand-total {
            font-size: 1.4rem;
            font-weight: 700;
            color: #2c3e50;
        }
        
        .action-buttons {
            display: flex;
            gap: 1rem;
            margin-top: 2rem;
        }
        
        .cart-btn {
            border-radius: 4px;
            padding: 0.8rem 1.5rem;
            font-weight: 600;
            text-decoration: none;
            display: inline-block;
            text-align: center;
            flex: 1;
            transition: all 0.3s ease;
            cursor: pointer;
            border: none;
            font-size: 1rem;
        }
        
        .cart-btn-primary {
            background-color: #e67e22;
            color: white;
        }
        
        .cart-btn-primary:hover {
            background-color: #d35400;
            transform: translateY(-2px);
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }
        
        .cart-btn-outline {
            color: #e67e22;
            border: 1px solid #e67e22;
            background-color: transparent;
        }
        
        .cart-btn-outline:hover {
            background-color: #e67e22;
            color: white;
        }
        
        .empty-cart {
            text-align: center;
            padding: 4rem 2rem;
        }
        
        .empty-cart-icon {
            font-size: 4rem;
            color: #7f8c8d;
            margin-bottom: 1.5rem;
            opacity: 0.5;
        }
        
        .empty-cart h4 {
            color: #2c3e50;
            margin-bottom: 1rem;
        }
        
        .empty-cart p {
            color: #7f8c8d;
            margin-bottom: 2rem;
        }
        
        .text-start {
            text-align: left;
        }
        
        .text-center {
            text-align: center;
        }
        
        .text-success {
            color: #27ae60;
        }
        
        .text-muted {
            color: #7f8c8d;
        }
        
        .table-responsive {
            overflow-x: auto;
        }
        
        .flex-fill {
            flex: 1;
        }
        
        .cart-footer {
            background-color: #d35400;
            color: white;
            padding: 1.5rem 0;
            margin-top: 20px;
        }
        
        .footer-content {
            max-width: 1200px;
            margin: 0 auto;
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 0 15px;
        }
        
        .footer-content a {
            color: white;
            text-decoration: none;
            margin-right: 1rem;
        }
        
        .footer-content a:hover {
            text-decoration: underline;
        }
        
        @media (max-width: 768px) {
            .cart-table thead {
                display: none;
            }
            
            .cart-table tr {
                display: block;
                margin-bottom: 1rem;
                border: 1px solid #e9ecef;
                border-radius: 8px;
                padding: 1rem;
            }
            
            .cart-table td {
                display: block;
                text-align: right;
                padding: 0.5rem 1rem;
                border-bottom: 1px solid #e9ecef;
            }
            
            .cart-table td:last-child {
                border-bottom: none;
            }
            
            .cart-table td::before {
                content: attr(data-label);
                float: left;
                font-weight: 600;
                color: #e67e22;
            }
            
            .action-buttons {
                flex-direction: column;
            }
            
            .footer-content {
                flex-direction: column;
                text-align: center;
                gap: 10px;
            }
        }
    </style>
</head>
<body>
    <div class="cart-page">
        <div class="cart-container">
            <div class="cart-header">
                <h3><i class="fas fa-shopping-cart"></i> Your Shopping Cart</h3>
                <p>Review your items and proceed to checkout</p>
            </div>
            
            <?php if (!empty($cart)): ?>
            <div class="cart-card">
                <div class="table-responsive">
                    <table class="cart-table">
                        <thead>
                            <tr>
                                <th class="text-start">Product</th>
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
                                <td class="text-start" data-label="Product">
                                    <div class="product-name"><?= h($item['product_name']) ?></div>
                                </td>
                                <td data-label="Price" class="product-price">$<?= number_format($item['price'],2) ?></td>
                                <td data-label="Quantity">
                                    <input type="number" min="1" value="<?= $item['quantity'] ?>" 
                                           class="quantity-input" 
                                           data-id="<?= $id ?>"
                                           data-price="<?= $item['price'] ?>">
                                </td>
                                <td data-label="Total" class="item-total">$<?= number_format($total,2) ?></td>
                                <td data-label="Action">
                                    <a href="<?= $this->Url->build(['action'=>'remove', $id]) ?>" class="remove-btn">
                                        <i class="fas fa-trash-alt"></i> Remove
                                    </a>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="cart-summary">
                <div class="summary-row">
                    <span>Subtotal</span>
                    <span id="subtotal">$<?= number_format($grandTotal, 2) ?></span>
                </div>
                <div class="summary-row">
                    <span>Shipping</span>
                    <span class="text-success">Free</span>
                </div>
                <div class="summary-row">
                    <span>Tax</span>
                    <span id="tax">$<?= number_format($grandTotal * 0.08, 2) ?></span>
                </div>
                <div class="summary-row">
                    <span class="grand-total">Grand Total</span>
                    <span id="grandTotal">$<?= number_format($grandTotal * 1.08, 2) ?></span>
                </div>
                
                <div class="action-buttons">
                    <a href="<?= $this->Url->build(['controller'=>'Products', 'action'=>'index']) ?>" class="cart-btn cart-btn-outline flex-fill">
                        <i class="fas fa-arrow-left"></i> Continue Shopping
                    </a>
                    <a href="<?= $this->Url->build(['action'=>'checkout']) ?>" class="cart-btn cart-btn-primary flex-fill">
                        Proceed to Checkout <i class="fas fa-credit-card"></i>
                    </a>
                </div>
                
                <div class="text-center" style="margin-top: 1.5rem;">
                    <p class="text-muted"><i class="fas fa-lock"></i> Secure checkout guaranteed</p>
                </div>
            </div>

            <?php else: ?>
            <div class="empty-cart">
                <div class="empty-cart-icon">
                    <i class="fas fa-shopping-cart"></i>
                </div>
                <h4>Your cart is empty</h4>
                <p>Looks like you haven't added any items to your cart yet.</p>
                <a href="<?= $this->Url->build(['controller'=>'Products', 'action'=>'index']) ?>" class="cart-btn cart-btn-primary">
                    <i class="fas fa-shopping-bag"></i> Start Shopping
                </a>
            </div>
            <?php endif; ?>
        </div>
    </div>

    <script>
        function updateTotals() {
            let subtotal = 0;
            document.querySelectorAll('.cart-table tbody tr').forEach(row => {
                const price = parseFloat(row.querySelector('.quantity-input').dataset.price);
                const quantity = parseInt(row.querySelector('.quantity-input').value);
                const total = price * quantity;
                row.querySelector('.item-total').textContent = '$' + total.toFixed(2);
                subtotal += total;
            });
    
            const tax = subtotal * 0.08;
            const grandTotal = subtotal + tax;
    
            document.getElementById('subtotal').textContent = '$' + subtotal.toFixed(2);
            document.getElementById('tax').textContent = '$' + tax.toFixed(2);
            document.getElementById('grandTotal').textContent = '$' + grandTotal.toFixed(2);
        }
    
        document.querySelectorAll('.quantity-input').forEach(input => {
            input.addEventListener('change', function() {
                if(this.value < 1) this.value = 1;
                updateTotals();
    
                // Optional: update on server
                const id = this.dataset.id;
                const quantity = parseInt(this.value);
                fetch("<?= $this->Url->build(['action'=>'updateQuantity']) ?>", {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-Token': '<?= $this->request->getAttribute('csrfToken') ?>'
                    },
                    body: JSON.stringify({id, quantity})
                })
                .catch(err => console.error(err));
            });
        });
    
        // Make table responsive on mobile
        document.querySelectorAll('.cart-table td').forEach(cell => {
            const header = cell.closest('table').querySelectorAll('th')[cell.cellIndex];
            if (header) {
                cell.setAttribute('data-label', header.textContent);
            }
        });
        
        const MAX_QUANTITY = 100; // set your quantity limit
        const MIN_QUANTITY = 1;  // optional minimum
        
        function updateTotals() {
            let subtotal = 0;
            document.querySelectorAll('.cart-table tbody tr').forEach(row => {
                const input = row.querySelector('.quantity-input');
                let quantity = parseInt(input.value);
        
                // Enforce quantity limits
                if (quantity > MAX_QUANTITY) {
                    quantity = MAX_QUANTITY;
                    input.value = MAX_QUANTITY;
                    showQuantityMessage(`Maximum quantity allowed is ${MAX_QUANTITY}`);
                }
                if (quantity < MIN_QUANTITY) {
                    quantity = MIN_QUANTITY;
                    input.value = MIN_QUANTITY;
                }
        
                const price = parseFloat(input.dataset.price);
                const total = price * quantity;
                row.querySelector('.item-total').textContent = '$' + total.toFixed(2);
                subtotal += total;
            });
        
            const tax = subtotal * 0.08;
            const grandTotal = subtotal + tax;
        
            document.getElementById('subtotal').textContent = '$' + subtotal.toFixed(2);
            document.getElementById('tax').textContent = '$' + tax.toFixed(2);
            document.getElementById('grandTotal').textContent = '$' + grandTotal.toFixed(2);
        }
        
        // Attach events to quantity inputs
        document.querySelectorAll('.quantity-input').forEach(input => {
            input.addEventListener('input', updateTotals);
            input.addEventListener('change', function() {
                const id = this.dataset.id;
                const quantity = parseInt(this.value);
        
                // Update on server
                fetch("<?= $this->Url->build(['action'=>'updateQuantity']) ?>", {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-Token': '<?= $this->request->getAttribute('csrfToken') ?>'
                    },
                    body: JSON.stringify({id, quantity})
                }).catch(err => console.error(err));
            });
        });
        
        // Initial totals calculation
        updateTotals();
        
        // Optional: continuously monitor quantities (in case they are updated programmatically)
        setInterval(updateTotals, 1000);
</script>

    </script>
</body>
</html>
