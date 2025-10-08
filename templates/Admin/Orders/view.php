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
</head>
<body class="bg-light admin-orders-page">

<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
  <div class="container-fluid">
    <a class="navbar-brand" href="<?= $this->Url->build(['prefix'=>'Admin','controller'=>'Admin','action'=>'index']) ?>">
      <i class="fas fa-shield-alt me-2"></i> Admin Panel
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
  <div class="row justify-content-center">
    <div class="col-lg-8">

      <!-- Order Header -->
      <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3 mb-0">
          <i class="fas fa-receipt text-warning me-2"></i> Order <?= h($order->order_number) ?>
        </h1>
        <span class="badge bg-warning text-dark"><?= strtoupper($order->status ?? 'PENDING') ?></span>
      </div>

      <!-- Customer Details Card -->
      <div class="card mb-4 shadow-sm">
        <div class="card-header bg-dark text-white">
          <i class="fas fa-user me-2"></i> Customer Details
        </div>
        <div class="card-body">
          <p><strong>Name:</strong> <?= h($order->full_name) ?></p>
          <p><strong>Email:</strong> <?= h($order->email) ?></p>
          <p><strong>Address:</strong> <?= h($order->address) ?>, <?= h($order->city) ?>, <?= h($order->postcode) ?></p>
          <p><strong>Payment Method:</strong> <?= h($order->payment_method) ?></p>
          <p><strong>Total:</strong> <span class="fw-bold">$<?= number_format($order->total, 2) ?></span></p>
        </div>
      </div>

      <!-- Order Items Table -->
      <div class="card mb-4 shadow-sm">
        <div class="card-header bg-dark text-white">
          <i class="fas fa-boxes me-2"></i> Items in Order
        </div>
        <div class="card-body p-0">
          <div class="table-responsive">
            <table class="table table-hover mb-0 align-middle">
              <thead class="table-dark">
                <tr>
                  <th>Product</th>
                  <th class="text-end">Price</th>
                  <th class="text-center">Quantity</th>
                  <th class="text-end">Subtotal</th>
                </tr>
              </thead>
              <tbody>
                <?php foreach ($order->order_items as $item): ?>
                <tr>
                  <td><?= h($item->product_name) ?></td>
                  <td class="text-end">$<?= number_format($item->price, 2) ?></td>
                  <td class="text-center"><?= h($item->quantity) ?></td>
                  <td class="text-end">$<?= number_format($item->price * $item->quantity, 2) ?></td>
                </tr>
                <?php endforeach; ?>
              </tbody>
            </table>
          </div>
        </div>
      </div>

      <!-- Back Button -->
      <div class="text-end">
        <?= $this->Html->link(
              '<i class="fas fa-arrow-left me-1"></i> Back to Orders',
              ['action' => 'index'],
              ['escape' => false, 'class' => 'btn btn-secondary']
        ) ?>
      </div>

    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<style>
body.admin-orders-page{
  min-height:100vh;
  background: radial-gradient(120% 140% at 20% 0%, #a49e9e 0%, #423a3a 60%, #141212 100%);
  font-size: 1.08rem;
}

/* Cards */
.card { border-radius: 12px; border: none; }
.card-header { font-weight: 600; font-size: 1.1rem; }

/* Table styling */
.table { border-radius: 12px; overflow: hidden; font-size: 1.06rem; }
.table thead th{ font-size: 1rem; padding:1rem; }
.table tbody td{ font-size: 1rem; padding:0.9rem; }
.table tbody tr:hover{ background-color:#f8f9fa; }

/* Buttons */
.btn { font-weight:600; }
</style>

</body>
</html>
