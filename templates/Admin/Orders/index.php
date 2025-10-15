<?php
/**
 * @var \App\View\AppView $this
 * @var \Cake\Datasource\ResultSetInterface|\Cake\Collection\CollectionInterface $orders
 */
$this->assign('title', 'Orders Dashboard');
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
      <i class="fa-solid fa-arrow-left"></i> Back To Admin Panel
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

      <!-- Dashboard Header -->
      <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3 mb-0">
          <i class="fas fa-receipt text-warning me-2"></i> Orders Dashboard
        </h1>
        <span class="badge bg-warning text-dark"><?= count($orders) ?> Total Orders</span>
      </div>

      <!-- Orders Table Card -->
      <div class="card shadow-sm">
        <div class="card-body p-0">
          <?php if (empty($orders)): ?>
            <div class="empty-state text-center py-5">
              <i class="fas fa-box-open fa-4x text-muted mb-3"></i>
              <h3 class="text-muted">No Orders Found</h3>
            </div>
          <?php else: ?>
            <div class="table-responsive">
              <table class="table table-hover mb-0 align-middle">
                <thead class="table-dark">
                  <tr>
                    <th>ID</th>
                    <th>Customer</th>
                    <th class="text-end">Total</th>
                    <th>Status</th>
                    <th>Payment</th>
                    <th>Created</th>
                    <th class="text-center">Actions</th>
                  </tr>
                </thead>
                <tbody>
                  <?php foreach ($orders as $order): ?>
                  <tr>
                    <td><?= $order->id ?></td>
                    <td><?= h($order->full_name) ?></td>
                    <td class="text-end">$<?= number_format($order->total, 2) ?></td>
                    <td>
                      <?php
                        $statusClass = match(strtolower($order->status)) {
                          'pending' => 'bg-secondary',
                          'processing' => 'bg-primary',
                          'completed' => 'bg-success',
                          'cancelled' => 'bg-danger',
                          default => 'bg-dark'
                        };
                      ?>
                      <span class="badge <?= $statusClass ?> text-white"><?= h($order->status) ?></span>
                    </td>
                    <td><?= h($order->payment_method) ?></td>
                    <td><?= $order->created->format('M d, Y H:i') ?></td>
                    <td class="text-center">
                      <?= $this->Html->link(
                            '<i class="fas fa-eye me-1"></i> View',
                            ['action' => 'view', $order->id],
                            ['escape' => false, 'class' => 'btn btn-sm btn-primary']
                      ) ?>
                    </td>
                  </tr>
                  <?php endforeach; ?>
                </tbody>
              </table>
            </div>
          <?php endif; ?>
        </div>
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

/* Card & Table */
.card { border-radius: 12px; border: none; }
.table { border-radius: 12px; overflow: hidden; font-size: 1.06rem; }
.table thead th{ font-size: 1rem; padding:1rem; }
.table tbody td{ font-size: 1rem; padding:0.9rem; vertical-align: middle; }
.table tbody tr:hover{ background-color:#f8f9fa; }

/* Badges */
.badge { font-weight:600; font-size:.9rem; }

/* Buttons */
.btn { font-weight:600; }
.btn-sm { padding:.35rem .7rem; font-size:.85rem; }
</style>

</body>
</html>
