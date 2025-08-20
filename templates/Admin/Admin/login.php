<!-- in /templates/Users/login.php -->
<div class="admin-form">
    <?= $this->Flash->render() ?>
    <h3>Admin Login</h3>
    <?= $this->Form->create() ?>
    <link rel="stylesheet" href="webroot/css/homepagestyle.css">
    <fieldset>
        <legend class="login"><?= __(singular: 'Please enter your username and password') ?></legend>
        <?= $this->Form->control('email', [
            'label' => [
                'text' => 'Email',
                'style' => 'color: black;'
            ],
            'required' => true, 
            'placeholder' => 'Enter Email',
        ]) ?>

        <?= $this->Form->control('password', [
            'label' => [
                'text' => 'Password',
                'style' => 'color: black;'
            ],
            'required' => true, 
            'placeholder' => 'Enter Password',
        ]) ?>
    </fieldset>
    <?= $this->Form->submit(__('Login')); ?>
    <?= $this->Form->end() ?>
</div>

