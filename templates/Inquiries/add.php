<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Inquiry $inquiry
 * @var \Cake\Collection\CollectionInterface|string[] $users
 */
?>
<div class="row">
    <aside class="column">
        <div class="side-nav">
            <h4 class="heading"><?= __('Actions') ?></h4>
            <?= $this->Html->link(__('List Inquiries'), ['action' => 'index'], ['class' => 'side-nav-item']) ?>
        </div>
    </aside>
    <div class="column column-80">
        <div class="inquiries form content">
            <?= $this->Form->create($inquiry) ?>
            <fieldset>
                <legend><?= __('Add Inquiry') ?></legend>
                <?php
                echo $this->Form->control('inquiry_time');
                echo $this->Form->control('complete');
                echo $this->Form->control('phonenumber');
                echo $this->Form->control('message');
                echo $this->Form->control('inquiry_type');
                echo $this->Form->control('email');
                echo $this->Form->control('user_id', ['options' => $users, 'empty' => true]);
                ?>
            </fieldset>
            <?= $this->Form->button(__('Submit')) ?>
            <?= $this->Form->end() ?>
        </div>
    </div>
</div>

<style>
    /* 表单标题 */
    .inquiries.form.content legend {
        color: black !important;
    }

    /* 所有 label */
    .inquiries.form.content label {
        color: black !important;
    }

    /* 输入框文字 */
    .inquiries.form.content input,
    .inquiries.form.content textarea,
    .inquiries.form.content select {
        color: black !important;
    }

    /* 按钮文字和背景 */
    /* 按钮文字和背景 */
    /* 按钮文字和背景 */
    /* 按钮文字和背景 */
    /* 按钮文字和背景 */
    .inquiries.form.content button {
        color: white !important;           /* 文字白色 */
        background-color: #007bff !important; /* 蓝色按钮背景 */
        border-color: #007bff !important;
    }
</style>
