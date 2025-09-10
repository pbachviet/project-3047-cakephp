<?php
/**
 * @var \App\View\AppView $this
 * @var \Cake\Datasource\ResultSetInterface|\App\Model\Entity\Product[] $products
 */
$this->assign('title', 'Products');

$isCountable = is_countable($products) || (is_object($products) && method_exists($products, 'count'));
$total = $isCountable ? (is_array($products) ? count($products) : $products->count()) : 0;
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title><?= h($this->fetch('title')) ?></title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" rel="stylesheet">
</head>
<body class="admin-products-page">

<!-- Admin header -->
<nav class="navbar navbar-dark bg-dark">
  <div class="container-fluid">
    <a class="navbar-brand d-flex align-items-center gap-2" href="<?= $this->Url->build(['prefix'=>'Admin','controller'=>'Admin','action'=>'index']) ?>">
      <i class="fa-solid fa-shield-halved"></i>
      <span>Admin Panel</span>
    </a>
    <div class="ms-auto d-flex align-items-center gap-3">
      <span class="navbar-text"><i class="fa-regular fa-user me-1"></i><?= h($this->Identity->get('email') ?? 'Administrator') ?></span>
      <a class="btn btn-outline-light btn-sm" href="<?= $this->Url->build(['prefix'=>'Admin','controller'=>'Admin','action'=>'logout']) ?>">
        <i class="fa-solid fa-right-from-bracket me-1"></i> Logout
      </a>
    </div>
  </div>
</nav>

<div class="container-lg mt-4">
  <div class="d-flex justify-content-between align-items-center mb-3">
    <div class="d-flex align-items-center gap-3">
      <h1 class="h3 m-0 d-flex align-items-center gap-2">
        <i class="fa-solid fa-bag-shopping text-primary"></i>
        Products
      </h1>
      <span class="badge bg-warning text-dark fs-6"><?= $this->Number->format($this->Paginator->param('count') ?? $total) ?> Total</span>
    </div>
    <div class="d-flex align-items-center gap-2">
      <?= $this->Html->link(
        '<i class="fa-solid fa-plus me-1"></i> New Product',
        ['action' => 'add'],
        ['escape' => false, 'class' => 'btn btn-primary']
      ) ?>
    </div>
  </div>

  <div class="card shadow-sm">
    <div class="card-body p-0">
      <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
          <thead class="table-dark">
            <tr>
              <th><?= $this->Paginator->sort('product_id', 'Product') ?></th>
              <th><?= $this->Paginator->sort('category_id', 'Category') ?></th>
              <th><?= $this->Paginator->sort('product_name', 'Product Name') ?></th>
              <th class="text-end"><?= $this->Paginator->sort('price', 'Price') ?></th>
              <th>Image</th>
              <th class="text-end"><?= $this->Paginator->sort('sales', 'Sales') ?></th>
              <th><?= $this->Paginator->sort('created_at', 'Created At') ?></th>
              <th class="text-center">Actions</th>
            </tr>
          </thead>
          <tbody>
          <?php foreach ($products as $p): ?>
            <tr>
              <td class="text-muted"><?= $this->Number->format($p->product_id) ?></td>
              <td>
                <?php if ($p->hasValue('category')): ?>
                  <?= $this->Html->link(
                        h($p->category->category_name),
                        ['prefix'=>'Admin','controller'=>'Categories','action'=>'view',$p->category->category_id]
                  ) ?>
                <?php else: ?>
                  <span class="text-muted">—</span>
                <?php endif; ?>
              </td>
              <td class="fw-semibold"><?= h($p->product_name) ?></td>
              <td class="text-end"><?= $this->Number->precision($p->price, 2) ?></td>
              <td>
                <div class="product-thumb">
                  <?= $this->Html->image(
                        (string)$p->image_url,
                        ['alt'=>$p->product_name, 'class'=>'img-fluid']
                  ) ?>
                </div>
              </td>
              <td class="text-end"><?= $p->sales === null ? '—' : $this->Number->format($p->sales) ?></td>
              <td class="text-muted"><?= h($p->created_at) ?></td>
              <td class="text-center">
                <div class="btn-group btn-group-sm" role="group">
                  <?= $this->Html->link(
                        '<i class="fa-regular fa-eye"></i> View',
                        ['action' => 'view', $p->product_id],
                        ['escape'=>false, 'class'=>'btn btn-outline-secondary']
                  ) ?>
                  <?= $this->Html->link(
                        '<i class="fa-regular fa-pen-to-square"></i> Edit',
                        ['action' => 'edit', $p->product_id],
                        ['escape'=>false, 'class'=>'btn btn-outline-primary']
                  ) ?>
                  <?= $this->Form->postLink(
                        '<i class="fa-regular fa-trash-can"></i> Delete',
                        ['action' => 'delete', $p->product_id],
                        [
                          'escape'=>false,
                          'class'=>'btn btn-outline-danger',
                          'confirm' => __('Are you sure you want to delete “{0}”?', $p->product_name)
                        ]
                  ) ?>
                </div>
              </td>
            </tr>
          <?php endforeach; ?>
          </tbody>
        </table>
      </div>

      <!-- paginator -->
      <div class="p-3 d-flex justify-content-between align-items-center">
        <div class="text-muted small">
          <?= $this->Paginator->counter('Page {{page}} of {{pages}}, showing {{current}} record(s) out of {{count}} total') ?>
        </div>
        <ul class="pagination mb-0">
          <?= $this->Paginator->first('« first', ['class'=>'page-link']) ?>
          <?= $this->Paginator->prev('‹ prev', ['class'=>'page-link']) ?>
          <?= $this->Paginator->numbers(['class'=>'page-link']) ?>
          <?= $this->Paginator->next('next ›', ['class'=>'page-link']) ?>
          <?= $this->Paginator->last('last »', ['class'=>'page-link']) ?>
        </ul>
      </div>
    </div>
  </div>
</div>

<style>
/* page background to match your admin theme */
.admin-products-page{
  min-height:100vh;
  background: radial-gradient(120% 140% at 20% 0%, #a49e9e 0%, #423a3a 60%, #141212 100%);
}

/* thumbnails */
.product-thumb{
  width: 88px; height: 56px; border-radius: 8px; overflow: hidden;
  background:#f3f4f6; display:flex; align-items:center; justify-content:center;
}
.product-thumb img{ object-fit: cover; width:100%; height:100%; }

/* nicer card + table feel */
.card{ border:0; border-radius: 14px; }
.table thead th{ font-weight:600; }
.table-hover tbody tr:hover{ background-color:#f8f9fa; }
</style>

</body>
</html>
