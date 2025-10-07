<h1>Manage Content Blocks</h1>

<?php
// Get the selected parent from the query string
$selectedParent = $this->request->getQuery('parent') ?? null;

// Ensure $blocks is an array
$blocksArray = is_array($blocks) ? $blocks : $blocks->toArray();

// Get unique, non-empty parents for dropdown
$parents = array_unique(array_filter(array_map(fn($b) => trim($b->parent), $blocksArray)));
?>

<p>Select a page/section to view its content blocks:</p>

<?= $this->Form->create(null, ['type' => 'get', 'url' => ['action' => 'index']]) ?>
<?= $this->Form->control('parent', [
    'type' => 'select',
    'options' => array_combine($parents, $parents),
    'empty' => '--- Choose a page/section ---',
    'label' => false,
    'value' => $selectedParent,
    'onchange' => 'this.form.submit();'
]) ?>
<?= $this->Form->end() ?>

<?php if ($selectedParent): ?>
    <hr>
    <h2>Content Blocks in "<?= h($selectedParent) ?>"</h2>

    <?php
    // Filter blocks for the selected parent
    $pageBlocks = array_filter($blocksArray, fn($b) => trim($b->parent) === $selectedParent);
    ?>

    <?php if (!empty($pageBlocks)): ?>
        <table class="table table-striped">
            <thead>
                <tr>
                    <th>Title</th>
                    <th>Type</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($pageBlocks as $b): ?>
                    <tr>
                        <td><?= h($b->label) ?></td>
                        <td><?= h($b->type) ?></td>
                        <td>
                            <?= $this->Html->link('Edit', [
                                'prefix' => 'Admin',
                                'controller' => 'ContentBlocks',
                                'action' => 'edit',
                                $b->id
                            ], ['class' => 'button']) ?>

                            <?= $this->Form->postLink('Delete', [
                                'prefix' => 'Admin',
                                'controller' => 'ContentBlocks',
                                'action' => 'delete',
                                $b->id
                            ], [
                                'confirm' => 'Are you sure you want to delete this block?',
                                'class' => 'button alert'
                            ]) ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php else: ?>
        <p>No content blocks found for this page.</p>
    <?php endif; ?>
<?php endif; ?>
