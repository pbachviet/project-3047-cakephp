<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Inquiry $inquiry
 */
?>
<div class="row">
    <aside class="column">
        <div class="side-nav">
            <h4 class="heading"><?= __('Actions') ?></h4>
            <?= $this->Html->link(__('Edit Inquiry'), ['action' => 'edit', $inquiry->id], ['class' => 'side-nav-item']) ?>
            <?= $this->Form->postLink(__('Delete Inquiry'), ['action' => 'delete', $inquiry->id], ['confirm' => __('Are you sure you want to delete # {0}?', $inquiry->id), 'class' => 'side-nav-item']) ?>
            <?= $this->Html->link(__('List Inquiries'), ['action' => 'index'], ['class' => 'side-nav-item']) ?>
            <?= $this->Html->link(__('New Inquiry'), ['action' => 'add'], ['class' => 'side-nav-item']) ?>
        </div>
    </aside>
    <div class="column column-80">
        <div class="inquiries view content">
            <h3><?= h($inquiry->email) ?></h3>
            <table>
                <tr>
                    <th><?= __('Id') ?></th>
                    <td><?= h($inquiry->id) ?></td>
                </tr>
                <tr>
                    <th><?= __('Phonenumber') ?></th>
                    <td><?= h($inquiry->phonenumber) ?></td>
                </tr>
                <tr>
                    <th><?= __('Inquiry Type') ?></th>
                    <td><?= h($inquiry->inquiry_type) ?></td>
                </tr>
                <tr>
                    <th><?= __('Email') ?></th>
                    <td><?= h($inquiry->email) ?></td>
                </tr>
                <tr>
                    <th><?= __('User') ?></th>
                    <td><?= $inquiry->hasValue('user') ? $this->Html->link($inquiry->user->email, ['controller' => 'Users', 'action' => 'view', $inquiry->user->id]) : '' ?></td>
                </tr>
                <tr>
                    <th><?= __('Inquiry Time') ?></th>
                    <td><?= h($inquiry->inquiry_time) ?></td>
                </tr>
                <tr>
                    <th><?= __('Complete') ?></th>
                    <td><?= $inquiry->complete ? __('Yes') : __('No'); ?></td>
                </tr>
            </table>
            <div class="text">
                <strong><?= __('Message') ?></strong>
                <blockquote>
                    <?= $this->Text->autoParagraph(h($inquiry->message)); ?>
                </blockquote>
            </div>
        </div>
    </div>
</div>