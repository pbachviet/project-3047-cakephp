<?php
$this->assign('title', 'Products');

$isCountable = is_countable($products) || (is_object($products) && method_exists($products, 'count'));
$total = $isCountable ? (is_array($products) ? count($products) : $products->count()) : 0;
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= h($this->fetch('title')) ?></title>
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" rel="stylesheet">
<style>
body.admin-products-page {
    font-family: 'Inter', 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    background: #f0f2f5;
    color: #1f2937;
    margin: 0;
}

.navbar {
    background: #1e293b;
    color: #fff;
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 1rem 2rem;
    box-shadow: 0 4px 12px rgba(0,0,0,0.1);
}
.navbar a {color: #fff; text-decoration: none; font-weight: 600; transition: 0.2s;}
.navbar a:hover {opacity: 0.8;}
.navbar .user-info {display: flex; align-items: center; gap: 1rem;}

.page-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin: 2rem;
}
.page-header h1 {
    font-size: 1.8rem;
    font-weight: 700;
    display: flex;
    align-items: center;
    gap: 0.5rem;
}
.page-header .badge {
    background-color: #facc15;
    color: #1f2937;
    font-weight: 600;
    padding: 5px 12px;
    border-radius: 12px;
    box-shadow: 0 2px 6px rgba(0,0,0,0.15);
}

}

.card {
    background: #fff;
    border-radius: 16px;
    box-shadow: 0 8px 20px rgba(0,0,0,0.08);
    margin: 0 2rem 2rem 2rem;
    overflow: hidden;
    transition: transform 0.3s ease, box-shadow 0.3s ease;
}


.table-responsive {
    overflow-x:auto;
    
}
table {
    width: 100%;
    border-collapse: collapse;
    border-spacing: 0;
    min-width: 900px;
    border-radius: 16px; 
    overflow: hidden;
}
thead {
    background: #2563eb;
    color: #fff;
}
thead th {
    padding: 16px;
    text-align: left;
    font-weight: 600;
}
thead th a {
    color: #fff;           
    text-decoration: none; 
    display: inline-flex;  
    align-items: center;
    gap: 0.3rem;            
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
tbody tr {
    background: #f9fafb;
    transition: transform 0.3s ease, background 0.3s ease;
}
tbody tr:hover {
    background: #e0f2fe;
}
td {padding: 12px 15px; vertical-align: middle;}

.product-thumb {
    width: 50px;
    height: 50px;
    border-radius: 12px;
    overflow: hidden;
    border: 1px solid #e2e8f0;
    display: flex;
    align-items: center;
    justify-content: center;
}
.product-thumb img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.btn-group {display: flex; gap: 6px;}
.btn {
    padding: 6px 12px;
    border-radius: 8px;
    font-size: 0.85rem;
    display: flex;
    align-items: center;
    gap: 5px;
    cursor: pointer;
    border: none;
    transition: all 0.2s;
}
.btn-primary {
    background: #2563eb; color: #fff;
}
.btn-primary:hover {background: #1e40af;}
.btn-secondary {
    background: #6b7280; color: #fff;
}
.btn-secondary:hover {background: #4b5563;}
.btn-danger {
    background: #dc2626; color: #fff;
}
.btn-danger:hover {background: #b91c1c;}

.pagination {
    display: flex; gap: 0.25rem;
    justify-content: flex-end; padding: 1rem;
}
.page-link {
    padding: 6px 12px;
    border-radius: 8px;
    background: #f3f4f6;
    color: #1f2937;
    text-decoration: none;
    transition: 0.2s;
}
.page-item.active .page-link {background: #2563eb; color: #fff;}
.page-link:hover {background: #e0e7ff;}

@media (max-width: 900px) {
    .page-header {flex-direction: column; align-items: flex-start; gap:0.5rem;}
    table {min-width: 600px;}
}
</style>
</head>
<body class="admin-products-page">

<!-- Navbar -->
<nav class="navbar">
    <a href="<?= $this->Url->build(['prefix'=>'Admin','controller'=>'Admin','action'=>'index']) ?>">
        <i class="fas fa-shield-halved"></i> Admin Panel
    </a>
    <div class="user-info">
        <span><i class="fas fa-user-circle"></i> <?= h($this->Identity->get('email') ?? 'Administrator') ?></span>
        <a href="<?= $this->Url->build(['prefix'=>'Admin','controller'=>'Admin','action'=>'logout']) ?>" class="btn btn-secondary">Logout</a>
    </div>
</nav>

<!-- Page Header -->
<div class="page-header">
    <h1><i class="fas fa-bag-shopping"></i> Products</h1>
    <span class="badge"><?= $total ?> Total</span>
</div>

<!-- Card Table -->
<div class="card">
    <div class="table-responsive">
        <table>
            <thead>
                <tr>
                <th><?= $this->Paginator->sort('product_id', 'Product') ?></th>
                <th><?= $this->Paginator->sort('category_id', 'Category') ?></th>
                <th><?= $this->Paginator->sort('product_name', 'Product Name') ?></th>
                <th class="text-end"><?= $this->Paginator->sort('price', 'Price') ?></th>
                <th>Image</th>
                <th class="text-end"><?= $this->Paginator->sort('sales', 'Sales') ?></th>
                <th><?= $this->Paginator->sort('created_at', 'Created At') ?></th>
                <th class="text-center">Actions</th>
                </tr>
            </thead>
            <tbody>
            <?php foreach ($products as $p): ?>
                <tr>
                    <td><?= $this->Number->format($p->product_id) ?></td>
                    <td>
                        <?php if ($p->hasValue('category')): ?>
                            <?= $this->Html->link(h($p->category->category_name), ['prefix'=>'Admin','controller'=>'Categories','action'=>'view',$p->category->category_id]) ?>
                        <?php else: ?>
                            <span class="text-muted">—</span>
                        <?php endif; ?>
                    </td>
                    <td class="fw-semibold"><?= h($p->product_name) ?></td>
                    <td><?= $this->Number->precision($p->price, 2) ?></td>
                    <td>
                        <div class="product-thumb">
                            <?= $this->Html->image((string)$p->image_url, ['alt'=>$p->product_name]) ?>
                        </div>
                    </td>
                    <td><?= $p->sales ?? '—' ?></td>
                    <td><?= h($p->created_at) ?></td>
                    <td>
                        <div class="btn-group">
                            <?= $this->Html->link('<i class="fas fa-eye"></i> View', ['action'=>'view', $p->product_id], ['escape'=>false,'class'=>'btn btn-primary']) ?>
                            <?= $this->Html->link('<i class="fas fa-pen"></i> Edit', ['action'=>'edit', $p->product_id], ['escape'=>false,'class'=>'btn btn-secondary']) ?>
                            <?= $this->Form->postLink('<i class="fas fa-trash"></i> Delete', ['action'=>'delete', $p->product_id], ['escape'=>false,'class'=>'btn btn-danger','confirm'=>'Are you sure?']) ?>
                        </div>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>

    <!-- Pagination -->
    <div class="pagination-container">
        <ul class="pagination">
            <?= $this->Paginator->first('« First') ?>
            <?= $this->Paginator->prev('‹ Prev') ?>
            <?= $this->Paginator->numbers() ?>
            <?= $this->Paginator->next('Next ›') ?>
            <?= $this->Paginator->last('Last »') ?>
        </ul>
    </div>
</div>

</body>
</html>
