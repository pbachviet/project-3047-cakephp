<?php
/**
 * @var \App\View\AppView $this
 * @var iterable<\App\Model\Entity\Inquiry> $inquiries
 */
?>
<div class="inquiries index content">
    <?= $this->Html->link(__('New Inquiry'), ['action' => 'add'], ['class' => 'button float-right']) ?>
    <h3><?= __('Inquiries page') ?></h3>
    <div class="table-responsive">
        <table>
            <thead>
                <tr>
                    <th><?= $this->Paginator->sort('id') ?></th>

                    <th><?= $this->Paginator->sort('user_name') ?></th>
                    <th><?= $this->Paginator->sort('phonenumber') ?></th>

                    <th><?= $this->Paginator->sort('email') ?></th>

<!--                    <th>--><?php //= $this->Paginator->sort('inquiry_type') ?><!--</th>-->
<!--                    <th>--><?php //= $this->Paginator->sort('complete') ?><!--</th>-->

                    <th><?= $this->Paginator->sort('inquiry_time') ?></th>
                    <th class="actions"><?= __('Actions') ?></th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($inquiries as $inquiry): ?>
                <tr>
                    <td><?= h($inquiry->id) ?></td>
<!--                    <td>--><?php //= $inquiry->hasValue('user') ? $this->Html->link($inquiry->user->email, ['controller' => 'Users', 'action' => 'view', $inquiry->user->id]) : '' ?><!--</td>-->
                    <td><?= h($inquiry->user_name) ?></td>


                    <td><?= h($inquiry->phonenumber) ?></td>

                    <td><?= h($inquiry->email) ?></td>
<!--                    <td>--><?php //= h($inquiry->inquiry_type) ?><!--</td>-->
<!--                    <td>--><?php //= h($inquiry->complete) ?><!--</td>-->
                    <td><?= h($inquiry->inquiry_time) ?></td>

                    <td class="actions">
                        <?= $this->Html->link(__('View'), ['action' => 'view', $inquiry->id]) ?>
                        <?= $this->Html->link(__('Edit'), ['action' => 'edit', $inquiry->id]) ?>
                        <?= $this->Form->postLink(
                            __('Delete'),
                            ['action' => 'delete', $inquiry->id],
                            [
                                'method' => 'delete',
                                'confirm' => __('Are you sure you want to delete # {0}?', $inquiry->id),
                            ]
                        ) ?>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <div class="paginator">
        <ul class="pagination">
            <?= $this->Paginator->first('<< ' . __('first')) ?>
            <?= $this->Paginator->prev('< ' . __('previous')) ?>
            <?= $this->Paginator->numbers() ?>
            <?= $this->Paginator->next(__('next') . ' >') ?>
            <?= $this->Paginator->last(__('last') . ' >>') ?>
        </ul>
        <p><?= $this->Paginator->counter(__('Page {{page}} of {{pages}}, showing {{current}} record(s) out of {{count}} total')) ?></p>
    </div>
</div>

<style>
    .table-responsive table {
        width: 100%;
        border-collapse: separate;
        border-spacing: 0;
        border-radius: 8px;
        overflow: hidden;
        box-shadow: 0 2px 6px rgba(0,0,0,0.1);
        font-size: 14px;
        color: #212529; 
        background: #fff;
    }

    .table-responsive table thead {
        background: #0d6efd; 
        color: #fff;
        text-align: left;
    }

    .table-responsive table th,
    .table-responsive table td {
        padding: 12px 15px;
        border-bottom: 1px solid #dee2e6;
    }

    .table-responsive table tbody tr:nth-child(even) {
        background: #f8f9fa; 
    }

    .table-responsive table tbody tr:hover {
        background: #e9f2ff; 
        transition: background 0.2s ease;
    }

    .table-responsive table td.actions a {
        margin-right: 8px;
        text-decoration: none;
        font-weight: 500;
    }

    .table-responsive table td.actions a:first-child {
        color: #0d6efd; 
    }

    .table-responsive table td.actions a:nth-child(2) {
        color: #198754; 
    }

    .table-responsive table td.actions a:last-child {
        color: #dc3545; 
    }


     .table-responsive table thead th,
     .table-responsive table thead th a {
         color: #ffffff !important;

     }

</style>


<style>
    a.button.float-right {
        display: inline-block;
        background-color: #007bff !important;
        border: 1px solid #007bff !important;
        color: #fff !important;
        padding: 6px 12px;
        border-radius: 4px;
        text-decoration: none !important;
        font-weight: 600;
    }

    a.button.float-right:hover,
    a.button.float-right:focus {
        background-color: #0056b3 !important;
        border-color: #0056b3 !important;
        color: #fff !important;
    }

    .paginator p {
        color: #373737 !important;
</style>

<!--1-->

