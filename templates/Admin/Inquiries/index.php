<?php
/**
 * @var \App\View\AppView $this
 * @var \Cake\Datasource\ResultSetInterface|\Cake\ORM\ResultSet $inquiries
 * @var array|null $user
 * @var string $title
 */

$this->assign('title', $title ?? 'Inquiry Submissions');

/** Bootstrap-like paginator templates */
$this->Paginator->setTemplates([
  'number'       => '<li class="page-item"><a class="page-link" href="{{url}}">{{text}}</a></li>',
  'current'      => '<li class="page-item active" aria-current="page"><span class="page-link">{{text}}</span></li>',
  'first'        => '<li class="page-item"><a class="page-link" href="{{url}}">{{text}}</a></li>',
  'last'         => '<li class="page-item"><a class="page-link" href="{{url}}">{{text}}</a></li>',
  'prevActive'   => '<li class="page-item"><a class="page-link" href="{{url}}" rel="prev">{{text}}</a></li>',
  'prevDisabled' => '<li class="page-item disabled"><span class="page-link">{{text}}</span></li>',
  'nextActive'   => '<li class="page-item"><a class="page-link" href="{{url}}" rel="next">{{text}}</a></li>',
  'nextDisabled' => '<li class="page-item disabled"><span class="page-link">{{text}}</span></li>',
  'ellipsis'     => '<li class="page-item disabled"><span class="page-link">&hellip;</span></li>',
  'counter'      => '{{start}}–{{end}} of {{count}}'
]);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title><?= h($this->fetch('title')) ?></title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet" />
</head>
<body class="bg-light admin-inquiries-page">

<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
  <div class="container-fluid">
    <a class="navbar-brand" href="<?= $this->Url->build(['prefix'=>'Admin','controller'=>'Admin','action'=>'index']) ?>">
      <i class="fas fa-shield-alt me-2"></i> Admin Panel
    </a>
    <div class="navbar-nav ms-auto">
      <span class="navbar-text me-3">
        <i class="fas fa-user-circle me-1"></i>
        <?= h($user['email'] ?? 'Administrator') ?>
      </span>
      <a href="<?= $this->Url->build(['controller' => 'Admin', 'action' => 'logout']) ?>" class="btn btn-outline-light btn-sm">
        <i class="fas fa-sign-out-alt me-1"></i> Logout
      </a>
    </div>
  </div>
</nav>

<div class="container-fluid mt-4">
  <div class="row">
    <div class="col-12">

      <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="mb-0"><i class="fas fa-envelope text-primary me-2"></i> Inquiry Submissions</h1>
        <span class="badge bg-warning text-dark">
          <?= $this->Paginator->counter('{{count}}') ?> Total
        </span>
      </div>

      <div class="card shadow-sm">
        <div class="card-body p-0">
          <?php if ($inquiries->items()->isEmpty()): ?>
            <div class="empty-state text-center py-5">
              <i class="fas fa-inbox fa-4x text-muted mb-3"></i>
              <h3 class="text-muted">No Inquiries Yet</h3>
            </div>
          <?php else: ?>
            <div class="table-responsive">
              <table class="table table-hover mb-0 align-middle">
                <thead class="table-dark">
                  <tr>
                    <th><i class="fas fa-user me-1"></i> Name</th>
                    <th><i class="fas fa-envelope me-1"></i> Email</th>
                    <th><i class="fas fa-phone me-1"></i> Phone</th>
                    <th><i class="fas fa-comment me-1"></i> Message</th>
                    <th><i class="fas fa-clock me-1"></i> Date &amp; Time</th>
                    <th style="width: 150px;" class="text-center"><i class="fas fa-cog me-1"></i> Actions</th>
                  </tr>
                </thead>
                <tbody>
                  <?php foreach ($inquiries as $inq): ?>
                    <tr>
                      <td>
                        <div class="d-flex align-items-center">
                          <div class="avatar-circle me-2">
                            <?= strtoupper(substr((string)$inq->user_name, 0, 1)) ?>
                          </div>
                          <?= h($inq->user_name) ?>
                        </div>
                      </td>
                      <td><?= h($inq->email) ?></td>
                      <td><i class="fas fa-phone text-success me-2"></i> <?= h(chunk_split(preg_replace('/\s+/', '', (string)$inq->phonenumber), 3, ' ')) ?></td>
                      <td><?= h($inq->message) ?></td>
                      <td>
                        <div><?= h($inq->inquiry_time?->format('M d, Y')) ?></div>
                        <div><?= h($inq->inquiry_time?->format('h:i A')) ?></div>
                      </td>
                      <td class="text-center">
                        <div class="btn-group">
                          <?= $this->Html->link(
                            '<i class="fas fa-eye"></i> View',
                            ['action' => 'view', $inq->id],
                            ['escape' => false, 'class' => 'btn btn-sm btn-secondary']
                          ) ?>
                          <?= $this->Form->postLink(
                            '<i class="fas fa-trash-alt"></i> Delete',
                            ['action' => 'delete', $inq->id],
                            [
                              'escape' => false,
                              'confirm' => 'Are you sure you want to delete this inquiry?',
                              'class' => 'btn btn-sm btn-danger'
                            ]
                          ) ?>
                        </div>
                      </td>
                    </tr>
                  <?php endforeach; ?>
                </tbody>
              </table>
            </div>

            <!-- Pagination footer -->
            <div class="card-footer d-flex justify-content-between align-items-center">
              <div>
                <?= $this->Paginator->counter() /* uses the template set above */ ?>
              </div>
              <nav aria-label="Inquiry pagination">
                <ul class="pagination mb-0">
                  <?= $this->Paginator->first('<i class="fas fa-angles-left"></i>', ['escape' => false]) ?>
                  <?= $this->Paginator->prev('<i class="fas fa-angle-left"></i> Prev', ['escape' => false]) ?>
                  <?= $this->Paginator->numbers() ?>
                  <?= $this->Paginator->next('Next <i class="fas fa-angle-right"></i>', ['escape' => false]) ?>
                  <?= $this->Paginator->last('<i class="fas fa-angles-right"></i>', ['escape' => false]) ?>
                </ul>
              </nav>
            </div>
          <?php endif; ?>
        </div>
      </div>

    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<style>
body.admin-inquiries-page{
  min-height:100vh;
  background: radial-gradient(120% 140% at 20% 0%, #a49e9e 0%, #423a3a 60%, #141212 100%);
}
.card { border: none; border-radius: 12px; }
.table { border-radius: 12px; overflow: hidden; }
.table thead th { background-color: #212529 !important; color: white; font-weight: 600; padding: 1.2rem; }
.table tbody td { padding: 1rem; border-bottom: 1px solid #e9ecef; vertical-align: middle; }
.table tbody tr:hover { background-color: #f8f9fa; }
.avatar-circle { width:36px; height:36px; background:linear-gradient(135deg,#eab308 0%,#a16207 100%); border-radius:50%; display:inline-flex; align-items:center; justify-content:center; color:#fff; font-weight:600; font-size:.95rem; }
.shadow-sm { box-shadow: 0 0.125rem 0.8rem rgba(0,0,0,.2) !important; }

.card-footer { background:#f8f9fa; border-top:1px solid #dee2e6; padding:.75rem 1rem; }
.pagination .page-item .page-link { border-radius: 6px; margin: 0 2px; }
.pagination .page-item.active .page-link { background-color:#0d6efd; border-color:#0d6efd; }
</style>

</body>
</html>
