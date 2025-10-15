<?php
$this->assign('title', 'Manage Content Blocks');

$selectedParent = $this->request->getQuery('parent') ?? null;
$blocksArray = is_array($blocks) ? $blocks : $blocks->toArray();
$parents = array_unique(array_filter(array_map(fn($b) => trim($b->parent), $blocksArray)));

$isCountable = !empty($blocksArray);
$total = $isCountable ? count($blocksArray) : 0;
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
<body class="bg-light admin-content-blocks-page">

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
        <h1 class="mb-0 d-flex align-items-center gap-2">
          <i class="fas fa-layer-group text-warning"></i>
          <span>Manage Content Blocks</span>
        </h1>
        <span class="badge bg-warning text-dark"><?= $total ?> Total</span>
      </div>

      <div class="card shadow-sm">
        <div class="card-body p-4">

          <!-- Parent Filter -->
          <p>Select a page/section to view its content blocks:</p>
          <?= $this->Form->create(null, ['type' => 'get', 'url' => ['action' => 'index']]) ?>
          <?= $this->Form->control('parent', [
              'type' => 'select',
              'options' => array_combine($parents, $parents),
              'empty' => '--- Choose a page/section ---',
              'label' => false,
              'value' => $selectedParent,
              'onchange' => 'this.form.submit();'
          ]) ?>
          <?= $this->Form->end() ?>

          <?php if ($selectedParent): ?>
            <hr>
            <h2 class="mb-3">Content Blocks in "<?= h($selectedParent) ?>"</h2>

            <?php
            $pageBlocks = array_filter($blocksArray, fn($b) => trim($b->parent) === $selectedParent);
            $pageTotal = count($pageBlocks);
            ?>

            <?php if ($pageTotal > 0): ?>
              <div class="table-responsive">
                <table class="table table-hover mb-0 align-middle">
                  <thead class="table-dark">
                    <tr>
                      <th>Title</th>
                      <th>Type</th>
                      <th class="text-center" style="width: 180px;">Actions</th>
                    </tr>
                  </thead>
                  <tbody>
                  <?php foreach ($pageBlocks as $b): ?>
                    <tr>
                      <td class="fw-semibold"><?= h($b->label) ?></td>
                      <td><?= h($b->type) ?></td>
                      <td class="text-center">
                        <div class="btn-group">
                          <?= $this->Html->link(
                                '<i class="fas fa-pen"></i> Edit',
                                ['prefix' => 'Admin', 'controller' => 'ContentBlocks', 'action' => 'edit', $b->id],
                                ['escape'=>false,'class'=>'btn btn-sm btn-secondary']
                              ) ?>
                          <?= $this->Form->postLink(
                                '<i class="fas fa-trash-alt"></i> Delete',
                                ['prefix' => 'Admin', 'controller' => 'ContentBlocks', 'action' => 'delete', $b->id],
                                ['escape'=>false,'class'=>'btn btn-sm btn-danger','confirm'=>'Are you sure you want to delete this block?']
                              ) ?>
                        </div>
                      </td>
                    </tr>
                  <?php endforeach; ?>
                  </tbody>
                </table>
              </div>
            <?php else: ?>
              <div class="empty-state text-center py-5">
                <i class="fas fa-file-alt fa-4x text-muted mb-3"></i>
                <h3 class="text-muted">No Content Blocks Found</h3>
              </div>
            <?php endif; ?>

          <?php endif; ?>
        </div>
      </div>

    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<style>
body.admin-content-blocks-page{
  min-height:100vh;
  background: radial-gradient(120% 140% at 20% 0%, #a49e9e 0%, #423a3a 60%, #141212 100%);
  font-size: 1.08rem;
}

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

/* Buttons */
.btn-group .btn{ margin-right:4px; }

/* Empty state */
.empty-state h3{ font-weight:500; }
</style>

</body>
</html>
