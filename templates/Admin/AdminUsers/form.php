<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Admin $admin
 * @var string $mode 'add'|'edit'
 */
$isEdit = ($mode ?? 'add') === 'edit';
$this->assign('title', $isEdit ? 'Edit User' : 'New User');
?>

<div class="admin-shell">
  <!-- Header bar -->
  <div class="admin-bar">
    <div class="bar-left">
      <span class="crumb"><i class="fa-solid fa-shield-halved"></i> Admin Panel</span>
      <span class="dot">•</span>
      <span class="crumb">Users</span>
      <span class="dot">•</span>
      <span class="crumb strong"><?= $isEdit ? 'Edit User' : 'New User' ?></span>
    </div>

    <!-- Right-aligned actions -->
    <div class="bar-right">
      <?= $this->Html->link('← Back', ['action' => 'index'], ['class' => 'btn-ghost']) ?>
      <?= $this->Html->tag('button',
            $isEdit ? 'Update' : 'Save',
            ['type' => 'submit', 'form' => 'user-form', 'class' => 'btn-gold btn-save'])
      ?>
    </div>
  </div>

  <?= $this->Flash->render() ?>

  <div class="card white">
    <div class="card-body">
      <?= $this->Form->create($admin, [
            'id' => 'user-form',
            'class' => 'sb-form',
            'autocomplete' => 'off'
          ]) ?>

      <div class="grid">
        <div class="cell">
          <?= $this->Form->control('first_name', [
            'label' => 'First Name',
            'class' => 'sb-input',
            'placeholder' => 'Jane',
            'autocapitalize' => 'words',
            'spellcheck' => 'false'
          ]) ?>
        </div>

        <div class="cell">
          <?= $this->Form->control('last_name', [
            'label' => 'Last Name',
            'class' => 'sb-input',
            'placeholder' => 'Doe',
            'autocapitalize' => 'words',
            'spellcheck' => 'false'
          ]) ?>
        </div>

        <div class="cell">
          <?= $this->Form->control('email', [
            'label' => 'Email *',
            'type' => 'email',
            'required' => true,
            'class' => 'sb-input',
            'placeholder' => 'admin@example.com',
            'autocomplete' => 'email',
            'inputmode' => 'email',
            'spellcheck' => 'false'
          ]) ?>
        </div>

        <div class="cell">
          <?= $this->Form->control('role', [
            'label'   => 'Role *',
            'type'    => 'select',
            // Keep your original roles; you can add more if needed
            'options' => [
              'manager' => 'Manager',
              'owner'   => 'Owner',
              // 'administrator' => 'Administrator',
              // 'staff' => 'Staff',
            ],
            'empty'    => 'Select a role',
            'required' => true,
            'class'    => 'sb-select',
            'spellcheck' => 'false'
          ]) ?>
        </div>

        <div class="cell span-2">
          <?= $this->Form->control('password', [
            'label' => $isEdit ? 'Password (leave blank to keep current)' : 'Password *',
            'type'  => 'password',
            'required' => !$isEdit,
            'class' => 'sb-input',
            'placeholder' => $isEdit ? 'Leave blank to keep current' : 'At least 8 characters',
            'autocomplete' => $isEdit ? 'new-password' : 'new-password',
            'minlength' => 8,
            'pattern' => '.{8,}'
          ]) ?>
          <div class="hint">Use 8+ characters with a mix of letters & numbers.</div>
        </div>
      </div>

      <?= $this->Form->end() ?>
    </div>
  </div>
</div>

<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet"/>

<style>
/* layout */
.admin-shell{max-width:1080px;margin:24px auto 64px;padding:0 12px}

/* header bar */
.admin-bar{
  display:flex;justify-content:space-between;align-items:center;
  background:#111318;border:1px solid #1f232b;border-radius:12px;
  padding:12px 14px;color:#e5e7eb;box-shadow:0 8px 20px rgba(0,0,0,.18);
  min-height:52px; /* keeps buttons vertically centered */
}
.bar-left{display:flex;gap:10px;align-items:center;font-size:14px}
.crumb{opacity:.88}
.crumb.strong{font-weight:800;color:#fff}
.dot{opacity:.5}
.bar-right{display:flex;gap:10px;align-items:center;margin-left:auto}

/* card */
.card.white{
  background:#fff;border:1px solid #e5e7eb;border-radius:14px;margin-top:12px;
  box-shadow:0 12px 28px rgba(17,24,39,.10)
}
.card-body{padding:18px}

/* grid */
.grid{display:grid;grid-template-columns:repeat(2, minmax(0,1fr));gap:14px}
.cell{display:flex;flex-direction:column}
.cell.span-2{grid-column:span 2}
@media (max-width: 720px){
  .grid{grid-template-columns:1fr}
  .cell.span-2{grid-column:span 1}
}

/* inputs */
.sb-form label{font-weight:800;color:#111827;margin-bottom:6px}
.sb-input,.sb-select{
  border:1.6px solid #e6e7ea;border-radius:12px;padding:12px 14px;
  font-size:15px;background:#fff
}
.sb-select{appearance:none;background-image:linear-gradient(180deg,#fff,#fff)}
.sb-input:focus,.sb-select:focus{
  border-color:#d4af37; outline:0; box-shadow:0 0 0 4px rgba(212,175,55,.22)
}
.sb-select{
  -webkit-appearance: none;
  -moz-appearance: none;
  appearance: none;

  box-sizing: border-box;
  width: 100%;

  border: 1px solid #e6e7ea;     
  border-radius: 12px;

  padding: 10px 14px;            
  min-height: 44px;               
  line-height: 1.4;               
  font-size: 15px;
  background: #fff;
}
.hint{font-size:12px;color:#6b7280;margin-top:6px}

/* errors from Cake */
.error-message{color:#b91c1c;font-weight:700;margin-top:6px}
.sb-form .error input,.sb-form .error select{
  border-color:#ef4444; box-shadow:0 0 0 4px rgba(239,68,68,.12)
}

/* buttons */
.btn-ghost{
  background:#1a1e25;border:1px solid #2a3039;color:#cfd6e1;
  padding:8px 12px;border-radius:10px;text-decoration:none;font-weight:800;
  display:inline-flex;align-items:center;gap:.5rem
}
.btn-ghost:hover{background:#222833}
.btn-gold{
  border:0;color:#141414;font-weight:900;border-radius:10px;padding:9px 14px;
  background-image:linear-gradient(180deg,#f9e8a6 0%,#e3c459 20%,#d4af37 55%,#b88a1b 100%);
  box-shadow:0 12px 24px rgba(212,175,55,.28), 0 1px 0 rgba(255,255,255,.4) inset;
  display:inline-flex;align-items:center;justify-content:center
}
.btn-gold:hover{filter:brightness(.98)}
.btn-save{min-width:84px;text-transform:uppercase;letter-spacing:.02em}
</style>
