<?php
/**
 * @var \App\View\AppView $this
 * @var \Cake\Datasource\ResultSetInterface|\Cake\Collection\CollectionInterface $products
 */
$this->assign('title', 'Products');

// detect archived view from query (?archived=1)
$showArchived = ($this->getRequest()->getQuery('archived') === '1');

$isCountable = is_countable($products) || (is_object($products) && method_exists($products, 'count'));
$total = $isCountable ? (is_array($products) ? count($products) : $products->count()) : 0;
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
<body class="bg-light admin-products-page">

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

      <!-- Page Header -->
      <div class="d-flex justify-content-between align-items-center mb-4">
        <div class="d-flex align-items-center gap-3">
          <h1 class="mb-0 d-flex align-items-center gap-2">
            <i class="fas fa-bag-shopping text-warning"></i>
            <span>Products</span>
          </h1>

          <!-- New Product button (pill) -->
          <?= $this->Html->link(
                '<i class="fa-solid fa-plus"></i>&nbsp;&nbsp;<span>New Product</span>',
                ['action' => 'add'],
                ['escape' => false, 'class' => 'btn btn-new-product']
          ) ?>

          <!-- View toggle -->
          <?php if (!$showArchived): ?>
            <?= $this->Html->link(
                  '<i class="fa-regular fa-box-archive"></i>&nbsp;&nbsp;Show Archived',
                  ['action' => 'index', '?' => ['archived' => '1']],
                  ['escape' => false, 'class' => 'btn btn-outline-secondary btn-sm ms-2']
            ) ?>
          <?php else: ?>
            <?= $this->Html->link(
                  '<i class="fa-solid fa-list"></i>&nbsp;&nbsp;Show Active',
                  ['action' => 'index'],
                  ['escape' => false, 'class' => 'btn btn-outline-secondary btn-sm ms-2']
            ) ?>
          <?php endif; ?>
        </div>

        <div class="d-flex align-items-center gap-2">
          <?php if ($showArchived): ?>
            <span class="badge bg-secondary"><i class="fa-regular fa-box-archive me-1"></i>Viewing Archived</span>
          <?php endif; ?>
          <span class="badge bg-warning text-dark"><?= $total ?> Total</span>
        </div>
      </div>

      <div class="card shadow-sm">
        <div class="card-body p-0">
          <?php if ($total === 0): ?>
            <div class="empty-state text-center py-5">
              <i class="fas fa-box-open fa-4x text-muted mb-3"></i>
              <h3 class="text-muted"><?= $showArchived ? 'No Archived Products' : 'No Products Yet' ?></h3>
            </div>
          <?php else: ?>
            <div class="table-responsive">
              <table class="table table-hover mb-0 align-middle">
                <thead class="table-dark">
                  <tr>
                    <th><i class="fas fa-layer-group me-1"></i> Category</th>
                    <th><i class="fas fa-tag me-1"></i> Product Name</th>
                    <th class="text-end"><i class="fas fa-dollar-sign me-1"></i> Price</th>
                    <th class="text-center"><i class="fas fa-image me-1"></i> Image</th>
                    <th class="text-end"><i class="fas fa-chart-line me-1"></i> Sales</th>
                    <th class="text-center"><i class="fas fa-cubes me-1"></i> Stock</th>
                    <th class="text-center"><i class="fas fa-clock me-1"></i> Created At</th>
                    <th class="text-center" style="width: 220px;"><i class="fas fa-cog me-1"></i> Actions</th>
                  </tr>
                </thead>
                <tbody>
                <?php foreach ($products as $p): ?>
                  <tr>
                    <td><?= $p->hasValue('category') ? h($p->category->category_name) : '—' ?></td>
                    <td class="fw-semibold">
                      <?= h($p->product_name) ?>
                      <?php if (!empty($p->archived_at)): ?>
                        <span class="badge bg-light text-muted border ms-2">Archived</span>
                      <?php endif; ?>
                    </td>
                    <td class="text-end">$<?= $this->Number->precision($p->price, 2) ?></td>
                    <td class="text-center">
                      <?php if (!empty($p->image_url)): ?>
                        <div class="thumb-square">
                          <?= $this->Html->image((string)$p->image_url, ['alt'=>$p->product_name]) ?>
                        </div>
                      <?php else: ?>
                        <div class="avatar-circle"><?= strtoupper(substr(h($p->product_name ?? 'P'),0,1)) ?></div>
                      <?php endif; ?>
                    </td>
                    <td class="text-end"><?= $p->sales !== null ? $this->Number->format($p->sales) : '—' ?></td>
                    <td class="text-center"><?= h($p->stock ?? 0) ?></td>
                    <td class="text-center">
                      <?php $dt = $p->created_at ?? null; $isDate = $dt instanceof \DateTimeInterface; ?>
                      <div><?= $isDate ? $dt->format('M d, Y') : h($p->created_at) ?></div>
                      <div><?= $isDate ? $dt->format('h:i A') : '' ?></div>
                    </td>
                    <td class="text-center">
                      <div class="btn-group">
                        <?= $this->Html->link(
                              '<i class="fas fa-eye"></i> View',
                              ['action'=>'view', $p->product_id],
                              ['escape'=>false,'class'=>'btn btn-sm btn-primary']
                            ) ?>
                        <?= $this->Html->link(
                              '<i class="fas fa-pen"></i> Edit',
                              ['action'=>'edit', $p->product_id],
                              ['escape'=>false,'class'=>'btn btn-sm btn-secondary']
                            ) ?>

                        <?php if (empty($p->archived_at)): ?>
                          <?= $this->Form->postLink(
                                '<i class="fa-regular fa-box-archive"></i> Archive',
                                ['action'=>'archive', $p->product_id],
                                [
                                  'escape'=>false,
                                  'class'=>'btn btn-sm btn-warning',
                                  'confirm'=>'Archive this product? You can restore it later.'
                                ]
                              ) ?>
                        <?php else: ?>
                          <?= $this->Form->postLink(
                                '<i class="fa-solid fa-arrow-rotate-left"></i> Unarchive',
                                ['action'=>'unarchive', $p->product_id],
                                ['escape'=>false,'class'=>'btn btn-sm btn-success']
                              ) ?>
                        <?php endif; ?>
                      </div>
                    </td>
                  </tr>
                <?php endforeach; ?>
                </tbody>
              </table>
            </div>

            <nav class="p-3">
              <ul class="pagination pagination-sm justify-content-end mb-0">
                <li class="page-item"><?= $this->Paginator->prev('‹ Prev', ['class'=>'page-link']) ?></li>
                <li class="page-item"><?= $this->Paginator->next('Next ›', ['class'=>'page-link']) ?></li>
              </ul>
            </nav>
          <?php endif; ?>
        </div>
      </div>

    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<style>
/* Background like inquiries */
body.admin-products-page{
  min-height:100vh;
  background: radial-gradient(120% 140% at 20% 0%, #a49e9e 0%, #423a3a 60%, #141212 100%);
  font-size: 1.08rem;
}

/* "New Product" pill */
.btn-new-product{
  display:inline-flex; align-items:center; gap:.5rem;
  padding:.85rem 1.4rem;
  border-radius:999px;
  border:0;
  font-weight:800;
  letter-spacing:.02em;
  color:#0f0a00;
  background:linear-gradient(180deg,#F2C233 0%, #D0890F 100%);
  box-shadow:
    inset 0 1px 0 rgba(255,255,255,.35),
    0 10px 18px rgba(0,0,0,.25);
  text-decoration:none;
}
.btn-new-product:hover{ filter:brightness(1.05); color:#0f0a00; }
.btn-new-product i{ font-weight:900; }

/* Card & Table */
.card { border: none; border-radius: 12px; }
.table { border-radius: 12px; overflow: hidden; font-size: 1.06rem; }
.table thead th{
  background-color:#212529 !important;
  color:#fff; font-weight:700;
  font-size:1.15rem;
  padding:1.2rem;
}
.table tbody td{
  font-size:1.05rem;
  padding:1.1rem;
  vertical-align:middle;
}
.table tbody tr:hover{ background-color:#f8f9fa; }

/* Column alignment & spacing */
.table thead th:nth-child(1),
.table tbody td:nth-child(1){ min-width:140px; }
.table thead th:nth-child(2),
.table tbody td:nth-child(2){ min-width:240px; }
.table thead th:nth-child(3),
.table tbody td:nth-child(3){ min-width:120px; text-align:right; }
.table thead th:nth-child(4),
.table tbody td:nth-child(4){ min-width:140px; text-align:center; }
.table thead th:nth-child(5),
.table tbody td:nth-child(5){ min-width:120px; text-align:right; }
.table thead th:nth-child(6),
.table tbody td:nth-child(6){ min-width:180px; text-align:center; }

/* Image thumbnails */
.thumb-square{
  width:50px; height:50px; border-radius:8px; overflow:hidden;
  border:1px solid #e0e0e0; display:inline-flex; align-items:center; justify-content:center;
}
.thumb-square img{ width:100%; height:100%; object-fit:cover; }

/* Fallback avatar */
.avatar-circle{
  width:40px; height:40px;
  background:linear-gradient(135deg,#eab308 0%,#a16207 100%);
  border-radius:50%; display:inline-flex; align-items:center; justify-content:center;
  color:#fff; font-weight:600; font-size:.95rem;
}

/* Buttons */
.btn-group .btn{ margin-right:4px; }
.btn-warning{ color:#111; }                 /* Archive */
.btn-success{ color:#fff; }                 /* Unarchive */
.badge.border{ border:1px solid #e5e7eb; }
</style>

</body>
</html>
