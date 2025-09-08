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
<!--            <div class="text">-->
            <div class="text message-text">
                <strong><?= __('Message') ?></strong>
                <blockquote>
                    <?= $this->Text->autoParagraph(h($inquiry->message)); ?>
                </blockquote>
            </div>
        </div>
    </div>
</div>

<style>
    /* 整体容器美化 */
    .inquiries.view.content {
        background-color: #fdfdfd;
        padding: 20px;
        border-radius: 10px;
        box-shadow: 0 4px 12px rgba(0,0,0,0.1);
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }

    /* 表格样式 */
    .inquiries.view.content table {
        width: 100%;
        border-collapse: collapse;
        margin-bottom: 20px;
    }

    .inquiries.view.content table th,
    .inquiries.view.content table td {
        padding: 12px 15px;
        text-align: left;
        color: #333;
        border-bottom: 1px solid #e0e0e0;
    }

    .inquiries.view.content table th {
        background-color: #f7f7f7;
        font-weight: 600;
    }

    /* Message 区块美化 */
    .text.message-text {
        background-color: #f9f9f9;
        padding: 15px 20px;
        border-left: 4px solid #007bff; /* 蓝色侧边条 */
        border-radius: 5px;
        margin-top: 15px;
    }

    .text.message-text strong {
        display: block;
        font-size: 1.1rem;
        margin-bottom: 10px;
        color: #007bff;
    }

    .text.message-text blockquote {
        margin: 0;
        padding-left: 10px;
        font-style: italic;
        color: #333;
        border-left: 3px solid #ccc;
    }

    /* 链接样式 */
    .inquiries.view.content a {
        color: #007bff;
        text-decoration: none;
    }

    .inquiries.view.content a:hover {
        text-decoration: underline;
    }

    /* 响应式 */
    @media (max-width: 768px) {
        .inquiries.view.content {
            padding: 15px;
        }

        .text.message-text {
            padding: 10px 15px;
        }
    }

    /* 响应式 */
    /* 响应式 */


</style>
