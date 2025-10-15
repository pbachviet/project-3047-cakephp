<?php
/**
 * @var \App\View\AppView $this
 * @var \Cake\Datasource\ResultSetInterface $admins
 * @var array|null $user
 */
$this->assign('title', 'Users');

$admins  = $admins ?? [];
$total   = $this->Paginator->param('count') ?? (is_countable($admins) ? count($admins) : (method_exists($admins ?? null, 'count') ? $admins->count() : 0));
$userEmail = $user['email'] ?? 'Administrator';

$initial = function($first, $last, $email) {
  $text = trim(($first ?? '') . ' ' . ($last ?? ''));
  $ch = $text !== '' ? mb_substr($text, 0, 1) : ($email ? mb_substr($email, 0, 1) : 'U');
  return strtoupper($ch);
};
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
<body class="bg-light admin-users-page">

<!-- Top nav (same pattern as inquiries page) -->
<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
  <div class="container-fluid">
    <a class="navbar-brand" href="<?= $this->Url->build(['prefix'=>'Admin','controller'=>'Admin','action'=>'index']) ?>">
      <i class="fa-solid fa-arrow-left"></i> Back To Admin Panel
    </a>
    <div class="navbar-nav ms-auto">
      <span class="navbar-text me-3">
        <i class="fas fa-user-circle me-1"></i>
        <?= h($userEmail) ?>
      </span>
      <a href="<?= $this->Url->build(['controller' => 'Admin', 'action' => 'logout']) ?>"
         class="btn btn-outline-light btn-sm">
        <i class="fas fa-sign-out-alt me-1"></i> Logout
      </a>
    </div>
  </div>
</nav>

<div class="container-fluid mt-4">
  <div class="row">
    <div class="col-12">

      <!-- Page header -->
      <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="mb-0">
          <i class="fas fa-users text-primary me-2"></i> Users
        </h1>
        <div class="d-flex align-items-center gap-2">
          <span class="badge bg-warning text-dark"><?= (int)$total ?> Total</span>
        </div>
      </div>

      <?= $this->Flash->render() ?>

      <div class="card shadow-sm">
        <div class="card-body p-0">
          <?php if (empty($admins)): ?>
            <div class="empty-state text-center py-5">
              <i class="fas fa-users-slash fa-4x text-muted mb-3"></i>
              <h3 class="text-muted">No Users Yet</h3>
            </div>
          <?php else: ?>
            <div class="table-responsive">
              <table class="table table-hover mb-0 align-middle">
                <thead class="table-dark">
                  <tr>
                    <th style="width:56px;"></th>
                    <th>First Name</th>
                    <th>Last Name</th>
                    <th>Email</th>
                    <th>Role</th>
                    <th>Created At</th>
                    <th style="width: 210px;" class="text-end">Actions</th>
                  </tr>
                </thead>
                <tbody>
                <?php foreach ($admins as $u): ?>
                  <tr>
                    <td>
                      <div class="avatar-circle"><?= $initial($u->first_name ?? '', $u->last_name ?? '', $u->email ?? '') ?></div>
                    </td>

                    <td>
                      <?= $this->Html->link(h($u->first_name ?: '—'),
                          ['action' => 'edit', $u->id],
                          ['class' => 'link-dark fw-semibold text-decoration-none']) ?>
                    </td>

                    <td>
                      <?= $this->Html->link(h($u->last_name ?: '—'),
                          ['action' => 'edit', $u->id],
                          ['class' => 'link-dark fw-semibold text-decoration-none']) ?>
                    </td>

                    <td><i class="fas fa-envelope-open text-primary me-2"></i><?= h($u->email) ?></td>

                    <td>
                      <?php $role = strtolower((string)($u->role ?? 'manager')); ?>
                      <?php if ($role === 'owner'): ?>
                        <span class="badge-soft badge-soft-owner"><i class="fa-solid fa-crown me-1"></i> Owner</span>
                      <?php else: ?>
                        <span class="badge-soft badge-soft-manager"><i class="fa-solid fa-user-gear me-1"></i> Manager</span>
                      <?php endif; ?>
                    </td>

                    <td>
                      <?php if (!empty($u->created)): ?>
                        <div><?= $u->created->i18nFormat('MMM dd, yyyy') ?></div>
                        <div><?= $u->created->i18nFormat('hh:mm a') ?></div>
                      <?php else: ?>
                        <span class="text-muted">—</span>
                      <?php endif; ?>
                    </td>

                    <td class="text-end">
                      <div class="btn-group">
                        <?= $this->Html->link(
                              '<i class="fas fa-pen"></i> Edit',
                              ['action' => 'edit', $u->id],
                              ['escape' => false, 'class' => 'btn btn-sm btn-primary']
                            ) ?>
                        <?= $this->Form->postLink(
                            '<i class="fas fa-envelope"></i> Send Reset Link',
                            ['prefix' => 'Admin', 'controller' => 'AdminUsers', 'action' => 'sendResetLink', $u->id],
                            [
                                'escape' => false,
                                'confirm' => 'Send a password reset email to this user?',
                                'class' => 'btn btn-sm btn-warning text-dark'
                            ]
                        ) ?>
                        <?= $this->Form->postLink(
                              '<i class="fas fa-trash-alt"></i> Delete',
                              ['action' => 'delete', $u->id],
                              [
                                'escape' => false,
                                'confirm' => 'Delete this user?',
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

            <!-- Pager (Prev/Next) -->
            <div class="d-flex justify-content-between align-items-center px-3 py-2 small text-muted">
              <div class="d-flex gap-3">
                <?= $this->Paginator->prev('‹ Prev', ['class'=>'link-primary text-decoration-none'], null, ['class'=>'text-muted text-decoration-none disabled']) ?>
                <?= $this->Paginator->next('Next ›', ['class'=>'link-primary text-decoration-none'], null, ['class'=>'text-muted text-decoration-none disabled']) ?>
              </div>
              <div>
                <?= $this->Paginator->counter('Page {{page}} of {{pages}}, showing {{current}} record(s) out of {{count}} total') ?>
              </div>
            </div>
          <?php endif; ?>
        </div>
      </div>

    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<style>
body.admin-users-page{
  min-height:100vh;
  background: radial-gradient(120% 140% at 20% 0%, #a49e9e 0%, #423a3a 60%, #141212 100%);
}

/* Card & table spacing to match inquiries look */
.card { border: none; border-radius: 12px; }
.table { border-radius: 12px; overflow: hidden; }
.table thead th { background-color: #212529 !important; color: white; font-weight: 600; padding: 1.2rem; }
.table tbody td { padding: 1rem; border-bottom: 1px solid #e9ecef; vertical-align: middle; font-size: 1.05rem; }
.table tbody tr:hover { background-color: #f8f9fa; }

/* Avatar circle (same style language as inquiries) */
.avatar-circle{
  width:36px; height:36px;
  background:linear-gradient(135deg,#eab308 0%,#a16207 100%);
  border-radius:50%;
  display:inline-flex; align-items:center; justify-content:center;
  color:#fff; font-weight:700; font-size:.95rem;
}

/* Soft role badges */
.badge-soft{
  display:inline-flex; align-items:center; gap:.35rem;
  padding:.35rem .6rem; border-radius:999px; font-weight:700; font-size:.9rem;
  border:1px solid transparent;
}
.badge-soft-owner   { background:#fff7e6; color:#92400e; border-color:#facc15; }
.badge-soft-manager { background:#eef2ff; color:#1e3a8a; border-color:#c7d2fe; }
</style>

</body>
</html>
