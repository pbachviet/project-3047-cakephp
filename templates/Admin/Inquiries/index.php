<?php
/**
 * @var \App\View\AppView $this
 * @var iterable|\Cake\Collection\CollectionInterface|\Cake\Datasource\ResultSetInterface $inquiries
 * @var array|null $user
 * @var string $title
 */
$this->assign('title', $title ?? 'Inquiry Submissions');

$inquiries = $inquiries ?? [];
$count = is_countable($inquiries) ? count($inquiries) : (is_object($inquiries) && method_exists($inquiries, 'count') ? $inquiries->count() : 0);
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
    <a class="navbar-brand" href="<?= $this->Url->build(['prefix'=>'Admin','controller'=>'Admin','action'=>'index']) ?>"><i class="fas fa-shield-alt me-2"></i> Admin Panel</a>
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
        <span class="badge bg-warning text-dark"><?= $count ?> Total</span>
      </div>

      <div class="card shadow-sm">
        <div class="card-body p-0">
          <?php if ($count === 0): ?>
            <div class="empty-state text-center py-5">
              <i class="fas fa-inbox fa-4x text-muted mb-3"></i>
              <h3 class="text-muted">No Inquiries Yet</h3>
            </div>
          <?php else: ?>
            <div class="table-responsive">
              <table class="table table-hover mb-0">
                <thead class="table-dark">
                  <tr>
                    <th><i class="fas fa-user me-1"></i> Name</th>
                    <th><i class="fas fa-envelope me-1"></i> Email</th>
                    <th><i class="fas fa-phone me-1"></i> Phone</th>
                    <th><i class="fas fa-comment me-1"></i> Message</th>
                    <th><i class="fas fa-clock me-1"></i> Date &amp; Time</th>
                    <th class="text-center"><i class="fas fa-cog me-1"></i> Actions</th>
                  </tr>
                </thead>
                <tbody>
                  <?php foreach ($inquiries as $inq): ?>
                    <tr>
                      <td><?= h($inq->user_name) ?></td>
                      <td><?= h($inq->email) ?></td>
                      <td><?= h($inq->phonenumber) ?></td>
                      <td><?= h($inq->message) ?></td>
                      <td>
                        <div><?= $inq->inquiry_time->format('M d, Y') ?></div>
                        <div><?= $inq->inquiry_time->format('h:i A') ?></div>
                      </td>
                      <td class="text-center">
                        <?= $this->Form->postLink(
                          '<i class="fas fa-trash-alt"></i> Delete',
                          ['action' => 'delete', $inq->id],
                          [
                            'escape' => false,
                            'confirm' => 'Are you sure you want to delete this inquiry?',
                            'class' => 'btn btn-sm btn-danger'
                          ]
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
body.admin-inquiries-page{
  min-height:100vh;
  background: radial-gradient(120% 140% at 20% 0%, #a49e9e 0%, #423a3a 60%, #141212 100%);
}
.card { border: none; border-radius: 12px; }
.table { border-radius: 12px; overflow: hidden; }
.table thead th { background-color: #212529 !important; color: white; font-weight: 600; padding: 1.2rem; }
.table tbody td { padding: 1.2rem; border-bottom: 1px solid #e9ecef; vertical-align: middle; }
.table tbody tr:hover { background-color: #f8f9fa; }
.table-fixed { table-layout: fixed; width: 100%; }
.clip { display:block; overflow:hidden; white-space:nowrap; text-overflow:ellipsis; min-width:0; }
.avatar-circle { width:36px; height:36px; min-width:36px; background:linear-gradient(135deg,#eab308 0%,#a16207 100%); border-radius:50%; display:inline-flex; align-items:center; justify-content:center; color:#fff; font-weight:600; font-size:.95rem; flex:0 0 36px; }
.row-link { cursor:pointer; }
.shadow-sm { box-shadow: 0 0.125rem 0.8rem rgba(0,0,0,.2) !important; }

.admin-inquiries-page { font-size: 18px; }
.admin-inquiries-page h1 { font-size: 2.7rem; }
.admin-inquiries-page .subtitle { font-size: 1.25rem; }
.admin-inquiries-page .navbar, .admin-inquiries-page .btn, .admin-inquiries-page .badge { font-size: 1.5rem; }
.admin-inquiries-page .total-badge { padding: .7rem 1.1rem; }
.admin-inquiries-page .table { font-size: 1.1rem; }
.admin-inquiries-page .table thead th { font-size: 1rem; }
.admin-inquiries-page .empty-title { font-size: 1.25rem; }
.admin-inquiries-page .empty-subtitle { font-size: 1rem; }

@media (max-width: 992px){
  colgroup col:nth-child(1){ width:26% !important; }
  colgroup col:nth-child(2){ width:34% !important; }
  colgroup col:nth-child(3){ width:30% !important; }
  colgroup col:nth-child(4){ width:10% !important; }
}
@media (max-width: 768px) {
  .admin-inquiries-page { font-size: 16px; }
  .admin-inquiries-page h1 { font-size: 2.1rem; }
  colgroup col:nth-child(1){ width:30% !important; }
  colgroup col:nth-child(2){ width:40% !important; }
  colgroup col:nth-child(3){ width:20% !important; }
  colgroup col:nth-child(4){ width:10% !important; }
}
</style>

<script>
document.querySelectorAll('tr.row-link').forEach(tr => {
  tr.addEventListener('click', e => {
    if (e.target.closest('a,button,input,label,textarea,select')) return;
    const href = tr.dataset.href;
    if (href) window.location = href;
  });
});
</script>

</body>
</html>
