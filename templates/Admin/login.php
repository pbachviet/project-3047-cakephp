<!-- in /templates/Users/login.php -->
<div class="admin form">
    <?= $this->Flash->render() ?>
    <h3>Admin Login</h3>
    <?= $this->Form->create() ?>
    <fieldset>
        <legend><?= __('Please enter your username and password') ?></legend>
        <?= $this->Form->control('email', ['required' => true,
        'placeholder' => "Enter Email"]) ?>
        <?= $this->Form->control('password', ['required' => true,
        'placeholder' => 'Enter Password',
        'type' => 'password']) ?>
    </fieldset>
    <?= $this->Form->submit(__('Login')); ?>
    <?= $this->Form->end() ?>
</div>

