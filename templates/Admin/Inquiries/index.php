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
    <a class="navbar-brand" href="<?= $this->Url->build(['prefix'=>'Admin','controller'=>'Admin','action'=>'index']) ?>"><i class="fa-solid fa-arrow-left"></i> Back To Admin Panel</a>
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
              <table class="table table-hover mb-0 align-middle">
                <thead class="table-dark">
                  <tr>
                    <th><i class="fas fa-user me-1"></i> Name</th>
                    <th><i class="fas fa-envelope me-1"></i> Email</th>
                    <th><i class="fas fa-phone me-1"></i> Phone</th>
                    <th><i class="fas fa-comment me-1"></i> Message</th>
                    <th><i class="fas fa-clock me-1"></i> Date &amp; Time</th>
                    <th><i class="fas fa-check-circle me-1"></i> Status</th>
                    <th style="width: 150px;" class="text-center"><i class="fas fa-cog me-1"></i> Actions</th>
                  </tr>
                </thead>
                <tbody>
                  <?php foreach ($inquiries as $inq): ?>
                    <?php
                      // Safe build links
                      $name = (string)($inq->user_name ?? '');
                      $email = (string)($inq->email ?? '');
                      $mailHref = $email ? 'mailto:' . $email : '#';

                      $phoneRaw = (string)($inq->phonenumber ?? '');
                      $phoneDigits = preg_replace('/\D+/', '', $phoneRaw) ?? '';
                      $telHref = $phoneDigits ? ('tel:' . $phoneDigits) : '#';
                      $phoneDisplay = $phoneRaw !== '' ? chunk_split($phoneRaw, 3, ' ') : '';

                      // Datetime guard
                      $dt = $inq->inquiry_time ?? $inq->created ?? null;

                      // Replied status (works with either boolean `replied` or timestamp `replied_at`)
                      $isReplied = !empty($inq->replied) || !empty($inq->replied_at);
                    ?>
                    <tr>
                      <td>
                        <div class="d-flex align-items-center">
                          <div class="avatar-circle me-2"><?= strtoupper(substr(h($name),0,1)) ?></div>
                          <?= h($name) ?>
                        </div>
                      </td>

                      <td>
                        <?php if ($email): ?>
                          <a class="link-soft" href="<?= h($mailHref) ?>" title="Email <?= h($name) ?>">
                            <i class="fas fa-envelope-open text-primary me-2"></i><?= h($email) ?>
                          </a>
                        <?php else: ?>
                          <span class="text-muted">—</span>
                        <?php endif; ?>
                      </td>

                      <td>
                        <i class="fas fa-phone text-success me-2"></i>
                        <?php if ($phoneDigits): ?>
                          <a class="link-soft" href="<?= h($telHref) ?>" title="Call <?= h($name) ?>">
                            <?= h($phoneDisplay) ?>
                          </a>
                        <?php else: ?>
                          <span class="text-muted">—</span>
                        <?php endif; ?>
                      </td>

                      <td><?= h($inq->message) ?></td>

                      <td>
                        <?php if ($dt): ?>
                          <div><?= $dt->format('M d, Y') ?></div>
                          <div><?= $dt->format('h:i A') ?></div>
                        <?php else: ?>
                          <span class="text-muted">—</span>
                        <?php endif; ?>
                      </td>

                      <td>
                        <?php if ($isReplied): ?>
                          <span class="badge-soft badge-soft-success"><i class="fa-solid fa-check me-1"></i> Replied</span>
                        <?php else: ?>
                          <span class="badge-soft badge-soft-danger"><i class="fa-regular fa-hourglass-half me-1"></i> Not Replied</span>
                        <?php endif; ?>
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
.table tbody td { padding: 1rem; border-bottom: 1px solid #e9ecef; vertical-align: middle; font-size:1.47rem; }
.table tbody tr:hover { background-color: #f8f9fa; }
.avatar-circle { width:36px; height:36px; background:linear-gradient(135deg,#eab308 0%,#a16207 100%); border-radius:50%; display:inline-flex; align-items:center; justify-content:center; color:#fff; font-weight:600; font-size:.95rem; }
.shadow-sm { box-shadow: 0 0.125rem 0.8rem rgba(0,0,0,.2) !important; }
.btn-group .btn { margin-right: 4px; }

/* Subtle link styling so email/phone look clickable but match the theme */
.table a.link-soft { color: #0d6efd; text-decoration: none; }
.table a.link-soft:hover { text-decoration: underline; }

/* Soft rounded status badges (look good with larger row text) */
.badge-soft{
  display:inline-flex; align-items:center; gap:.35rem;
  padding:.35rem .6rem; border-radius:999px; font-weight:700; font-size:.95rem;
  border:1px solid transparent;
}
.badge-soft-success{ background:#d1fae5; color:#065f46; border-color:#10b981; }
.badge-soft-danger{ background:#fee2e2; color:#991b1b; border-color:#ef4444; }
</style>

</body>
</html>
