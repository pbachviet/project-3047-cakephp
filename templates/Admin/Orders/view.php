<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Order $order
 */
$this->assign('title', 'View Order: ' . h($order->order_number));
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title><?= h($this->fetch('title')) ?></title>

  <!-- Bootstrap & FontAwesome -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet" />
  
  <!-- Google Fonts for premium typography -->
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
</head>
<body class="admin-orders-page">

<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
  <div class="container-fluid">
    <a class="navbar-brand d-flex align-items-center" href="<?= $this->Url->build(['prefix'=>'Admin','controller'=>'Admin','action'=>'index']) ?>">
      <i class="fa-solid fa-arrow-left me-2"></i> Back To Admin Panel
    </a>
    <div class="navbar-nav ms-auto">
      <span class="navbar-text me-3">
        <i class="fas fa-user-circle me-1"></i>
        <?= h($this->Identity->get('email') ?? 'Administrator') ?>
      </span>
      <a href="<?= $this->Url->build(['prefix'=>'Admin','controller'=>'Admin','action'=>'logout']) ?>" class="btn btn-outline-light btn-sm">
        <i class="fas fa-sign-out-alt me-1"></i> Logout
      </a>
    </div>
  </div>
</nav>

<div class="container-fluid mt-4">
  <div class="row">
    <div class="col-12">

      <!-- Order Header with status indicator -->
      <div class="order-header-card card mb-4">
        <div class="card-body p-4">
          <div class="d-flex justify-content-between align-items-center">
            <div>
              <h1 class="h3 mb-1">
                <i class="fas fa-receipt me-2"></i> Order <?= h($order->order_number) ?>
              </h1>
              <p class="text-muted mb-0">Placed on <?= $order->created->format('F j, Y \a\t g:i A') ?></p>
            </div>
            <div class="text-end">
              <span class="status-badge badge"><?= strtoupper($order->status ?? 'PENDING') ?></span>
              <p class="total-amount mt-2 mb-0">$<?= number_format($order->total, 2) ?></p>
            </div>
          </div>
        </div>
      </div>

      <div class="row">
        <!-- Customer Details Card -->
        <div class="col-lg-6 mb-4">
          <div class="card h-100 shadow-sm">
            <div class="card-header d-flex align-items-center">
              <i class="fas fa-user me-2"></i> Customer Details
            </div>
            <div class="card-body">
              <div class="customer-info">
                <div class="info-item mb-3">
                  <div class="info-label">Full Name</div>
                  <div class="info-value"><?= h($order->full_name) ?></div>
                </div>
                <div class="info-item mb-3">
                  <div class="info-label">Email Address</div>
                  <div class="info-value"><?= h($order->email) ?></div>
                </div>
                <div class="info-item mb-3">
                  <div class="info-label">Shipping Address</div>
                  <div class="info-value"><?= h($order->address) ?>, <?= h($order->city) ?>, <?= h($order->postcode) ?></div>
                </div>
                <div class="info-item">
                  <div class="info-label">Payment Method</div>
                  <div class="info-value"><?= h($order->payment_method) ?></div>
                </div>
              </div>
            </div>
          </div>
        </div>

        <!-- Order Summary Card -->
        <div class="col-lg-6 mb-4">
          <div class="card h-100 shadow-sm">
            <div class="card-header d-flex align-items-center">
              <i class="fas fa-clipboard-list me-2"></i> Order Summary
            </div>
            <div class="card-body">
              <div class="order-summary">
                <div class="summary-row d-flex justify-content-between mb-2">
                  <span>Subtotal</span>
                  <span>$<?= number_format($order->total, 2) ?></span>
                </div>
                <div class="summary-row d-flex justify-content-between mb-2">
                  <span>Shipping</span>
                  <span>Free</span>
                </div>
                <div class="summary-row d-flex justify-content-between mb-2">
                  <span>Tax</span>
                  <span>Included</span>
                </div>
                <hr>
                <div class="summary-row d-flex justify-content-between fw-bold">
                  <span>Total</span>
                  <span>$<?= number_format($order->total, 2) ?></span>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- Order Items Table Card -->
      <div class="card mb-4 shadow-sm">
        <div class="card-header d-flex align-items-center">
          <i class="fas fa-boxes me-2"></i> Order Items
        </div>
        <div class="card-body p-0">
          <?php if (!empty($order->order_items)): ?>
            <div class="table-responsive">
              <table class="table table-hover mb-0 align-middle">
                <thead>
                  <tr>
                    <th class="ps-4">Product</th>
                    <th class="text-end">Price</th>
                    <th class="text-center">Quantity</th>
                    <th class="text-end pe-4">Subtotal</th>
                  </tr>
                </thead>
                <tbody>
                  <?php foreach ($order->order_items as $item): ?>
                  <tr>
                    <td class="ps-4">
                      <div class="d-flex align-items-center">
                        <div class="product-icon me-3">
                          <i class="fas fa-box"></i>
                        </div>
                        <div>
                          <div class="fw-medium"><?= h($item->product_name) ?></div>
                          <small class="text-muted">SKU: <?= h($item->id) ?></small>
                        </div>
                      </div>
                    </td>
                    <td class="text-end">$<?= number_format($item->price, 2) ?></td>
                    <td class="text-center">
                      <span class="quantity-badge"><?= h($item->quantity) ?></span>
                    </td>
                    <td class="text-end fw-bold pe-4">$<?= number_format($item->price * $item->quantity, 2) ?></td>
                  </tr>
                  <?php endforeach; ?>
                </tbody>
              </table>
            </div>
          <?php else: ?>
            <div class="empty-state text-center py-5">
              <i class="fas fa-box-open fa-4x mb-3"></i>
              <h3 class="text-muted">No Items Found</h3>
            </div>
          <?php endif; ?>
        </div>
      </div>

        <?= $this->Html->link(
              '<i class="fas fa-arrow-left me-1"></i> Back to Orders',
              ['action'=>'index'],
              ['escape'=>false, 'class'=>'btn btn-back']
        ) ?>

    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<style>
:root {
  --primary-color: #2c3e50;
  --secondary-color: #3498db;
  --accent-color: #e67e22;
  --yellow-color: #f1c40f;
  --yellow-dark: #f39c12;
  --light-bg: #f8f9fa;
  --card-shadow: 0 4px 20px rgba(0,0,0,0.08);
  --hover-shadow: 0 8px 30px rgba(0,0,0,0.12);
}

body.admin-orders-page {
  font-family: 'Inter', sans-serif;
  background: linear-gradient(135deg, #f5f7fa 0%, #e4edf5 100%);
  min-height: 100vh;
  color: #34495e;
  font-weight: 400;
  line-height: 1.6;
}

/* Cards */
.card {
  border: none;
  border-radius: 12px;
  box-shadow: var(--card-shadow);
  transition: transform 0.3s ease, box-shadow 0.3s ease;
  overflow: hidden;
}

.card:hover {
  transform: translateY(-5px);
  box-shadow: var(--hover-shadow);
}

.card-header {
  background: linear-gradient(135deg, var(--primary-color) 0%, #3a5169 100%);
  color: white;
  font-weight: 600;
  padding: 1rem 1.5rem;
  border-bottom: none;
}

/* Order Header Card */
.order-header-card {
  background: linear-gradient(135deg, #ffffff 0%, #f8fafc 100%);
  border-left: 4px solid var(--accent-color);
}

.status-badge {
  background: linear-gradient(135deg, var(--accent-color) 0%, #d35400 100%);
  padding: 0.5rem 1rem;
  font-size: 0.85rem;
  font-weight: 600;
  border-radius: 50px;
  box-shadow: 0 2px 5px rgba(230, 126, 34, 0.3);
}

.total-amount {
  font-size: 1.5rem;
  font-weight: 700;
  color: var(--primary-color);
}

/* Customer Info */
.info-item .info-label {
  font-size: 0.85rem;
  color: #7f8c8d;
  font-weight: 500;
  margin-bottom: 0.25rem;
}

.info-item .info-value {
  font-weight: 500;
  color: var(--primary-color);
}

/* Table Styling */
.table {
  border-radius: 12px;
  overflow: hidden;
  font-size: 0.95rem;
}

.table thead {
  background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
}

.table thead th {
  border-bottom: 1px solid #e9ecef;
  font-weight: 600;
  padding: 1rem;
  color: var(--primary-color);
}

.table tbody td {
  padding: 1rem;
  vertical-align: middle;
  border-bottom: 1px solid #f1f3f4;
}

.table tbody tr:last-child td {
  border-bottom: none;
}

.table tbody tr:hover {
  background-color: rgba(52, 152, 219, 0.05);
}

/* Product Icon */
.product-icon {
  width: 40px;
  height: 40px;
  border-radius: 8px;
  background: linear-gradient(135deg, #3498db 0%, #2980b9 100%);
  display: flex;
  align-items: center;
  justify-content: center;
  color: white;
}

/* Quantity Badge */
.quantity-badge {
  display: inline-block;
  background: #f1f3f4;
  color: var(--primary-color);
  width: 30px;
  height: 30px;
  border-radius: 50%;
  text-align: center;
  line-height: 30px;
  font-weight: 600;
}

/* Buttons */
.btn {
  font-weight: 500;
  border-radius: 8px;
  padding: 0.5rem 1.5rem;
  transition: all 0.3s ease;
}

.btn-primary {
  background: linear-gradient(135deg, var(--secondary-color) 0%, #2980b9 100%);
  border: none;
}

.btn-primary:hover {
  transform: translateY(-2px);
  box-shadow: 0 5px 15px rgba(52, 152, 219, 0.4);
}

/* UPDATED: Yellow Back Button */
.btn-back {
  background: linear-gradient(135deg, var(--yellow-color) 0%, var(--yellow-dark) 100%);
  color: #2d3436;
  border: 1px solid #f1c40f;
  font-weight: 600;
}

.btn-back:hover {
  background: linear-gradient(135deg, #f39c12 0%, #e67e22 100%);
  color: #2d3436;
  transform: translateY(-2px);
  box-shadow: 0 5px 15px rgba(241, 196, 15, 0.4);
  border-color: #f39c12;
}

.btn-outline-primary {
  border-color: #3498db;
  color: #3498db;
}

.btn-outline-primary:hover {
  background-color: #3498db;
  border-color: #3498db;
  color: white;
}

/* Empty State */
.empty-state {
  color: #bdc3c7;
}

.empty-state i {
  opacity: 0.5;
}

/* Responsive adjustments */
@media (max-width: 768px) {
  .order-header-card .d-flex {
    flex-direction: column;
    align-items: flex-start !important;
  }
  
  .order-header-card .text-end {
    text-align: left !important;
    margin-top: 1rem;
  }
  
  .d-flex.justify-content-between.mb-5 {
    flex-direction: column;
    gap: 1rem;
  }
  
  .d-flex.justify-content-between.mb-5 > div {
    width: 100%;
    display: flex;
    flex-direction: column;
    gap: 0.5rem;
  }
}
</style>

</body>
</html>