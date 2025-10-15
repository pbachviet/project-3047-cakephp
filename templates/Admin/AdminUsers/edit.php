<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Admin $user
 * @var array $roles
 */
$this->assign('title', 'Edit User');
?>

<div class="card-wrapper">
    <div class="card">
        <div class="card-header">
            <h4 class="mb-0">Edit User</h4>
        </div>

        <div class="avatar-container">
            <div class="avatar-circle">
                <?php
                    $first = (string)($user->first_name ?? '');
                    $last  = (string)($user->last_name ?? '');
                    $initials = strtoupper(substr($first, 0, 1) . substr($last, 0, 1));
                    echo $initials ?: '?';
                ?>
            </div>
        </div>
        
        <div class="card-body">
            <?= $this->Form->create($user, ['class' => 'needs-validation', 'novalidate' => true]) ?>

            <div>
                <?= $this->Form->control('first_name', [
                    'label' => 'First Name',
                    'class' => 'form-control',
                    'required' => true
                ]) ?>
            </div>

            <div>
                <?= $this->Form->control('last_name', [
                    'label' => 'Last Name',
                    'class' => 'form-control'
                ]) ?>
            </div>

            <div>
                <?= $this->Form->control('email', [
                    'label' => 'Email',
                    'class' => 'form-control',
                    'required' => true
                ]) ?>
            </div>

            <div class="button-group">
                <?= $this->Form->button('<i class="fas fa-save"></i> Save', [
                    'type' => 'submit',
                    'class' => 'btn btn-primary',
                    'escapeTitle' => false
                ]) ?>
                <?= $this->Html->link('<i class="fas fa-times"></i> Cancel', 
                    ['action' => 'index'], [
                        'class' => 'btn btn-secondary',
                        'escape' => false
                    ]) ?>
            </div>

            <?= $this->Form->end() ?>
        </div>
    </div>
</div>

<style>
body.admin-users-page {
    min-height: 100vh;
    display: flex;
    justify-content: center;
    align-items: flex-start; /* align from top */
    background: linear-gradient(145deg, #0f1115 0%, #1f2230 100%);
    font-family: 'Inter', sans-serif;
    margin: 0;
    padding-top: 3rem; /* optional spacing from top */
}

/* Card wrapper centered horizontally */
.card-wrapper {
    display: flex;
    justify-content: center;
    width: 100%;
    padding: 2rem;
}

/* Card design */
.card {
    width: 100%;
    max-width: 520px;
    border-radius: 24px;
    background: rgba(255, 255, 255, 0.05);
    backdrop-filter: blur(30px);
    box-shadow: 0 30px 60px rgba(0, 0, 0, 0.75);
    border: 1px solid rgba(255, 255, 255, 0.12);
    overflow: hidden;
    display: flex;
    flex-direction: column;
    align-items: center;
    transition: transform 0.4s ease, box-shadow 0.4s ease;
    transform: translateY(-30px); /* move card up slightly */
}
.card:hover {
    transform: translateY(-38px);
    box-shadow: 0 35px 80px rgba(0, 0, 0, 0.85);
}

/* Card Header */
.card-header {
    width: 100%;
    text-align: center;
    padding: 2rem 1rem 1rem 1rem;
    background: linear-gradient(135deg, #fbbf24 0%, #f97316 100%);
    color: #fff;
    font-weight: 700;
}

/* Avatar container */
.avatar-container {
    display: flex;
    justify-content: center;
    width: 100%;
    margin-top: 1.5rem;
    z-index: 1;
}

/* Avatar circle */
.avatar-circle {
    width: 120px;
    height: 120px;
    background: linear-gradient(135deg, #fbbf24 0%, #f97316 100%);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-weight: 700;
    font-size: 2.5rem;
    color: #fff;
    box-shadow: 0 15px 30px rgba(0,0,0,0.6), 0 0 15px rgba(251,191,36,0.3);
    transition: transform 0.3s ease, box-shadow 0.3s ease;
}
.avatar-circle:hover {
    transform: scale(1.08);
    box-shadow: 0 20px 40px rgba(0,0,0,0.7), 0 0 20px rgba(251,191,36,0.5);
}

/* Card Body */
.card-body {
    padding: 3rem 2.5rem;
    color: #e5e5e5;
    display: flex;
    flex-direction: column;
    gap: 2rem;
    width: 100%;
}

/* Form inputs */
.form-control, .form-select {
    border-radius: 16px;
    padding: 1rem 1.5rem;
    border: 1px solid rgba(255,255,255,0.25);
    background: rgba(255,255,255,0.08);
    color: #fff;
    font-size: 1.05rem;
    width: 100%;
    transition: all 0.3s ease;
}
.form-control:focus, .form-select:focus {
    border-color: #fbbf24;
    box-shadow: 0 0 0 0.3rem rgba(251,191,36,0.3);
    background: rgba(255,255,255,0.12);
}

/* Buttons */
.btn-primary {
    border-radius: 16px;
    padding: 0.85rem 2.5rem;
    font-weight: 700;
    background: linear-gradient(135deg, #fbbf24 0%, #f97316 100%);
    border: none;
    color: #121212;
    font-size: 1.05rem;
    display: flex;
    align-items: center;
    justify-content: center;
    transition: all 0.3s ease;
}
.btn-primary:hover {
    background: linear-gradient(135deg, #fff3bf 0%, #fbbf24 100%);
    transform: translateY(-3px);
    box-shadow: 0 12px 35px rgba(0,0,0,0.5);
}

.btn-secondary {
    border-radius: 16px;
    padding: 0.85rem 2.5rem;
    font-weight: 600;
    background-color: rgba(255,255,255,0.1);
    border: 1px solid rgba(255,255,255,0.25);
    color: #fff;
    display: flex;
    align-items: center;
    justify-content: center;
    transition: all 0.3s ease;
}
.btn-secondary:hover {
    background-color: rgba(255,255,255,0.2);
    transform: translateY(-3px);
}

/* Button group */
.button-group {
    display: flex;
    justify-content: flex-end;
    gap: 1.5rem;
    flex-wrap: wrap;
}

/* Responsive */
@media (max-width: 576px) {
    .card-body { padding: 2.5rem 1.5rem; }
    .button-group { flex-direction: column; }
    .btn-primary, .btn-secondary { width: 100%; text-align: center; }
}
</style>
