<h2>Orders Dashboard</h2>
<table>
    <thead>
        <tr>
            <th>ID</th><th>Customer</th><th>Total</th><th>Status</th><th>Payment</th><th>Created</th><th>Actions</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($orders as $order): ?>
            <tr>
                <td><?= $order->id ?></td>
                <td><?= h($order->full_name) ?></td>
                <td>$<?= number_format($order->total, 2) ?></td>
                <td><?= h($order->status) ?></td>
                <td><?= h($order->payment_method) ?></td>
                <td><?= $order->created->format('Y-m-d H:i') ?></td>
                <td><?= $this->Html->link('View', ['action' => 'view', $order->id]) ?></td>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>
