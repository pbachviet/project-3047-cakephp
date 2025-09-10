<div class="admin-dashboard">
    <h1><?= h($title) ?></h1>
    <p>Welcome, <?= $this->Identity->get('email') ?>!</p>

    <ul>
        <li><a href="<?= $this->Url->build(['controller' => 'Products', 'action' => 'index', 'prefix' => false]) ?>">Manage Products</a></li>
        <li><a href="<?= $this->Url->build(['controller' => 'Categories', 'action' => 'index', 'prefix' => false]) ?>">Manage Categories</a></li>
        <li><a href="<?= $this->Url->build(['controller' => 'Inquiries', 'action' => 'index', 'prefix' => false]) ?>">View Inquiries</a></li>
        <li><a href="<?= $this->Url->build(['prefix' => 'Admin', 'controller' => 'Admin', 'action' => 'logout']) ?>">Logout</a></li>
    </ul>
</div>
