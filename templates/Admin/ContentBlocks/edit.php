<h1 class="mb-4">Edit Content Block</h1>

<div class="content-block-form">
    <?= $this->Form->create($block, ['type' => 'file']) ?>

    <div class="form-group mb-3">
        <?= $this->Form->control('label', [
            'label' => 'Block Title',
            'required' => true,
            'class' => 'form-control'
        ]) ?>
    </div>

    <div class="form-group mb-3">
        <?= $this->Form->control('type', [
            'label' => 'Block Type',
            'type' => 'select',
            'options' => ['text' => 'Text', 'image' => 'Image'],
            'empty' => '--- Select Type ---',
            'value' => $block->type ?? '',
            'required' => true,
            'class' => 'form-select'
        ]) ?>
    </div>

    <div class="form-group mb-4">
       <?php if ($block->type === 'image' && !empty($block->value)): ?>
            <p><strong>Current Image:</strong></p>
            <img src="<?= $this->Url->build('/img/' . h($block->value)) ?>" 
                alt="Current Image" 
                style="max-width:200px; display:block; margin-bottom:10px;">
        <?php endif; ?>

        <?= $this->Form->control('value', [
            'label' => $block->type === 'image' ? 'Upload New Image' : 'Content',
            'type' => $block->type === 'image' ? 'file' : 'textarea',
            'value' => $block->type === 'image' ? null : $block->value,
            'rows' => 5,
            'class' => 'form-control'
        ]) ?>
    </div>

    <div class="form-actions">
        <?= $this->Form->button(__('Save'), ['class' => 'btn btn-primary me-2']) ?>
        <?= $this->Html->link('Cancel', 
            ['prefix' => 'Admin', 'controller' => 'ContentBlocks', 'action' => 'index'], 
            ['class' => 'btn btn-secondary']
        ) ?>
    </div>

    <?= $this->Form->end() ?>
</div>

<style>
.content-block-form {
    max-width: 600px;
    margin: 0 auto;
    padding: 20px;
    background: #f8f9fa;
    border-radius: 10px;
    box-shadow: 0 2px 6px rgba(0,0,0,0.1);
}
.form-group label {
    font-weight: 600;
}
.form-actions {
    display: flex;
    justify-content: flex-start;
    align-items: center;
}
</style>
