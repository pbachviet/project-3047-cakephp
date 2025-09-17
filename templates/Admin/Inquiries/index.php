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
                    <?php
                      // Build safe links
                      $email = (string)($inq->email ?? '');
                      $mailHref = 'mailto:' . $email;

                      $phoneRaw = (string)($inq->phonenumber ?? '');
                      $phoneDigits = preg_replace('/\D+/', '', $phoneRaw) ?? '';
                      $telHref = 'tel:' . $phoneDigits; // href uses digits only
                      $phoneDisplay = chunk_split($phoneRaw, 3, ' '); // keep your spaced display
                    ?>
                    <tr>
                      <td>
                        <div class="d-flex align-items-center">
                          <div class="avatar-circle me-2"><?= strtoupper(substr(h($inq->user_name),0,1)) ?></div>
                          <?= h($inq->user_name) ?>
                        </div>
                      </td>

                      <!-- Email: clickable mailto -->
                      <td>
                        <a class="link-soft" href="<?= h($mailHref) ?>" title="Email <?= h($inq->user_name) ?>">
                          <i class="fas fa-envelope-open text-primary me-2"></i><?= h($email) ?>
                        </a>
                      </td>

                      <!-- Phone: clickable tel -->
                      <td>
                        <i class="fas fa-phone text-success me-2"></i>
                        <?php if ($phoneDigits): ?>
                          <a class="link-soft" href="<?= h($telHref) ?>" title="Call <?= h($inq->user_name) ?>">
                            <?= h($phoneDisplay) ?>
                          </a>
                        <?php else: ?>
                          <?= h($phoneDisplay) ?>
                        <?php endif; ?>
                      </td>

                      <td><?= h($inq->message) ?></td>

                      <td>
                        <div><?= $inq->inquiry_time->format('M d, Y') ?></div>
                        <div><?= $inq->inquiry_time->format('h:i A') ?></div>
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
.table tbody td { padding: 1rem; border-bottom: 1px solid #e9ecef; vertical-align: middle; font-size:1.40rem; }
.table tbody tr:hover { background-color: #f8f9fa; }
.avatar-circle { width:36px; height:36px; background:linear-gradient(135deg,#eab308 0%,#a16207 100%); border-radius:50%; display:inline-flex; align-items:center; justify-content:center; color:#fff; font-weight:600; font-size:.95rem; }
.shadow-sm { box-shadow: 0 0.125rem 0.8rem rgba(0,0,0,.2) !important; }
.btn-group .btn { margin-right: 4px; }

/* Subtle link styling so email/phone look clickable but match the theme */
.table a.link-soft { color: #0d6efd; text-decoration: none; }
.table a.link-soft:hover { text-decoration: underline; }
</style>

</body>
</html>
