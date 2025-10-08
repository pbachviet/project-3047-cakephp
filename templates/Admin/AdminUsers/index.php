<?php
$this->assign('title', 'Users');
?>

<div class="admin-dashboard">
  <div class="wrap">
    <div class="users-header">
      <h2>Users</h2>
      <?= $this->Html->link('NEW USER', ['action' => 'add'], ['class' => 'btn-primary sb-pill']) ?>
    </div>

    <?= $this->Flash->render() ?>

    <div class="card">
      <table class="users-table">
        <thead>
          <tr>
            <th>First Name</th>
            <th>Last Name</th>
            <th>Email</th>
            <th><?= $this->Paginator->sort('created', 'Created') ?></th>
            <th>Modified</th>
            <th>Actions</th>
          </tr>
        </thead>
        <tbody>
        <?php foreach ($admins as $u): ?>
          <tr>
            <td><?= $this->Html->link(h($u->first_name ?: '—'), ['action'=>'edit', $u->id]) ?></td>
            <td><?= $this->Html->link(h($u->last_name  ?: '—'), ['action'=>'edit', $u->id]) ?></td>
            <td><?= h($u->email) ?></td>
            <td><?= $u->created? $u->created->i18nFormat('d/M/y, h:mm a') : '—' ?></td>
            <td><?= $u->modified? $u->modified->i18nFormat('d/M/y, h:mm a') : '—' ?></td>
            <td class="actions">
              <?= $this->Html->link('Edit', ['action'=>'edit',$u->id]) ?>
              <?= $this->Html->link('Change Password', ['action'=>'password',$u->id]) ?>
              <?= $this->Form->postLink('Delete', ['action'=>'delete',$u->id], [
                    'confirm'=>'Delete this user?', 'escapeTitle'=>false
              ]) ?>
            </td>
          </tr>
        <?php endforeach; ?>
        </tbody>
      </table>

      <div class="pager">
        <span><?= $this->Paginator->prev('< previous', ['escape'=>false], null, ['class'=>'disabled']) ?></span>
        <span><?= $this->Paginator->next('next >', ['escape'=>false], null, ['class'=>'disabled']) ?></span>
        <span class="summary">
          Page <?= $this->Paginator->counter('{{page}}') ?> of <?= $this->Paginator->counter('{{pages}}') ?>,
          showing <?= $this->Paginator->counter('{{current}}') ?> record(s) out of <?= $this->Paginator->counter('{{count}}') ?> total
        </span>
      </div>
    </div>
  </div>
</div>

<style>
.users-header{display:flex;justify-content:space-between;align-items:center;margin:8px 0 16px}
.users-header h2{font-size:28px;font-weight:800;margin:0}
.sb-pill{padding:10px 16px;border-radius:10px}
.card{background:#1b1717;border-radius:16px;padding:12px 12px 2px;box-shadow:0 10px 24px rgba(0,0,0,.35)}
.users-table{width:100%;border-collapse:separate;border-spacing:0}
.users-table th,.users-table td{padding:14px 12px;border-bottom:1px solid #2c2727}
.users-table thead th{color:#cfd2d9;font-weight:800;font-size:14px}
.users-table tbody td{color:#f1f1f2}
.users-table tbody tr:hover td{background:#211c1c}
.actions a{margin-right:14px;font-weight:700}
.pager{display:flex;align-items:center;gap:18px;padding:12px;color:#c9cbd1}
.pager .summary{margin-left:auto;color:#9ea2ab}
.btn-primary{background-image:linear-gradient(180deg,#f9e8a6 0%,#e3c459 20%,#d4af37 55%,#b88a1b 100%);color:#141414;font-weight:800;border-radius:12px;padding:10px 14px;display:inline-block}
</style>
