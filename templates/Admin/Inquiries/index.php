<?php
$this->assign('title', $title ?? 'Inquiry Submissions');

$this->Paginator->setTemplates([
    'number'       => '<li class="page-item"><a class="page-link" href="{{url}}">{{text}}</a></li>',
    'current'      => '<li class="page-item active"><span class="page-link">{{text}}</span></li>',
    'first'        => '<li class="page-item"><a class="page-link" href="{{url}}">{{text}}</a></li>',
    'last'         => '<li class="page-item"><a class="page-link" href="{{url}}">{{text}}</a></li>',
    'prevActive'   => '<li class="page-item"><a class="page-link" href="{{url}}" rel="prev">{{text}}</a></li>',
    'prevDisabled' => '<li class="page-item disabled"><span class="page-link">{{text}}</span></li>',
    'nextActive'   => '<li class="page-item"><a class="page-link" href="{{url}}" rel="next">{{text}}</a></li>',
    'nextDisabled' => '<li class="page-item disabled"><span class="page-link">{{text}}</span></li>',
    'ellipsis'     => '<li class="page-item disabled"><span class="page-link">&hellip;</span></li>',
    'counter'      => '{{start}}–{{end}} of {{count}}'
]);
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= h($this->fetch('title')) ?></title>
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
<style>
/* Reset */
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

body {
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    background-color: #f4f5f7;
    color: #333;
}

.navbar {
    display: flex;
    justify-content: space-between;
    align-items: center;
    background-color: #1f2937;
    padding: 15px 30px;
    color: white;
}

.navbar a {
    color: white;
    text-decoration: none;
    font-weight: 600;
}

.navbar .user-info {
    display: flex;
    align-items: center;
    gap: 15px;
}

.page-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin: 30px;
}

.page-header h1 {
    font-size: 1.8rem;
    font-weight: 600;
    display: flex;
    align-items: center;
    gap: 10px;
    color: #111827;
}

.badge {
    background-color: #facc15;
    color: #1f2937;
    padding: 5px 12px;
    border-radius: 12px;
    font-weight: 600;
}

.card {
    background-color: white;
    border-radius: 12px;
    box-shadow: 0 8px 20px rgba(0,0,0,0.08);
    margin: 0 30px 30px 30px;
    overflow: hidden;
}

.table-container {
    overflow-x: auto;
}

table {
    width: 100%;
    border-collapse: collapse;
    min-width: 800px;
}

table th:first-child,
table td:first-child {
    padding-left: 20px; 
}

table th,
table td {
    padding-right: 10px;
    padding-top: 10px;
    padding-bottom: 10px;
}


thead {
    background-color: #2563eb;
    color: white;
}

thead th {
    padding: 15px;
    text-align: left;
    font-weight: 600;
}

tbody tr {
    background-color: #f9fafb;
    transition: transform 0.2s, background-color 0.2s;
}

tbody tr:hover {
    background-color: #e0f2fe;
    transform: translateY(-2px);
}

td {
    padding: 12px 15px;
    vertical-align: middle;
}

.avatar-circle {
    width: 35px;
    height: 35px;
    background-color: #2563eb;
    color: white;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-weight: 600;
    margin-right: 10px;
}

.btn-group {
    display: flex;
    gap: 5px;
}

.btn {
    padding: 5px 12px;
    border-radius: 6px;
    cursor: pointer;
    border: none;
    font-size: 0.85rem;
    display: flex;
    align-items: center;
    gap: 5px;
    transition: all 0.2s;
}

.btn-secondary {
    background-color: #6b7280;
    color: white;
}

.btn-secondary:hover {
    background-color: #4b5563;
}

.btn-danger {
    background-color: #dc2626;
    color: white;
}

.btn-danger:hover {
    background-color: #b91c1c;
}

.empty-state {
    padding: 60px;
    text-align: center;
    color: #6b7280;
}

.empty-state i {
    font-size: 60px;
    margin-bottom: 20px;
}


.pagination {
    list-style: none;
    display: flex;
    gap: 5px;
}

.page-item {
}

.page-item .page-link {
    padding: 6px 12px;
    border-radius: 6px;
    background-color: #f3f4f6;
    color: #111827;
    text-decoration: none;
    display: inline-block;
    transition: background-color 0.2s;
}

.page-item.active .page-link {
    background-color: #2563eb;
    color: white;
}

.page-item .page-link:hover {
    background-color: #e0e7ff;
}

.card-footer {
    padding: 12px 20px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    background-color: #f9fafb;
    border-top: 1px solid #e5e7eb;
}

@media (max-width: 900px) {
    .page-header {
        flex-direction: column;
        align-items: flex-start;
        gap: 10px;
    }
    table {
        min-width: 600px;
    }
}
</style>
</head>
<body>

<nav class="navbar">
    <a href="<?= $this->Url->build(['prefix'=>'Admin','controller'=>'Admin','action'=>'index']) ?>"><i class="fas fa-shield-alt"></i> Admin Panel</a>
    <div class="user-info">
        <span><i class="fas fa-user-circle"></i> <?= h($user['email'] ?? 'Administrator') ?></span>
        <a href="<?= $this->Url->build(['controller'=>'Admin','action'=>'logout']) ?>" class="btn btn-secondary">Logout</a>
    </div>
</nav>

<div class="page-header">
    <h1><i class="fas fa-envelope"></i> Inquiry Submissions</h1>
    <span class="badge"><?= $this->Paginator->counter('{{count}}') ?> Total</span>
</div>

<div class="card">
    <?php if ($inquiries->items()->isEmpty()): ?>
        <div class="empty-state">
            <i class="fas fa-inbox"></i>
            <h3>No Inquiries Yet</h3>
        </div>
    <?php else: ?>
    <div class="table-container">
        <table>
            <thead>
                <tr>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Phone</th>
                    <th>Message</th>
                    <th>Date & Time</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($inquiries as $inq): ?>
                <tr>
                    <td class="d-flex align-items-center">
                        <div class="avatar-circle"><?= strtoupper(substr((string)$inq->user_name,0,1)) ?></div>
                        <?= h($inq->user_name) ?>
                    </td>
                    <td><?= h($inq->email) ?></td>
                    <td><i class="fas fa-phone text-success"></i> <?= h(chunk_split(preg_replace('/\s+/', '', (string)$inq->phonenumber), 3, ' ')) ?></td>
                    <td><?= h($inq->message) ?></td>
                    <td>
                        <div><?= h($inq->inquiry_time?->format('M d, Y')) ?></div>
                        <div><?= h($inq->inquiry_time?->format('h:i A')) ?></div>
                    </td>
                    <td>
                        <div class="btn-group">
                            <?= $this->Html->link('<i class="fas fa-eye"></i> View', ['action'=>'view',$inq->id], ['escape'=>false,'class'=>'btn btn-secondary']) ?>
                            <?= $this->Form->postLink('<i class="fas fa-trash-alt"></i> Delete', ['action'=>'delete',$inq->id], ['escape'=>false,'confirm'=>'Are you sure?','class'=>'btn btn-danger']) ?>
                        </div>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>

    <div class="card-footer">
        <?= $this->Paginator->counter() ?>
        <ul class="pagination">
            <?= $this->Paginator->first('<i class="fas fa-angles-left"></i>',['escape'=>false]) ?>
            <?= $this->Paginator->prev('<i class="fas fa-angle-left"></i> Prev',['escape'=>false]) ?>
            <?= $this->Paginator->numbers() ?>
            <?= $this->Paginator->next('Next <i class="fas fa-angle-right"></i>',['escape'=>false]) ?>
            <?= $this->Paginator->last('<i class="fas fa-angles-right"></i>',['escape'=>false]) ?>
        </ul>
    </div>
    <?php endif; ?>
</div>

</body>
</html>
