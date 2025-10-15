<h1>Forgot your password?</h1>
<p>Enter your email address to receive a reset link.</p>

<?= $this->Form->create() ?>
<?= $this->Form->control('email', [
    'label' => 'Email Address',
    'required' => true,
    'type' => 'email'
]) ?>
<?= $this->Form->button('Send Reset Link', ['class' => 'btn btn-primary mt-2']) ?>
<?= $this->Form->end() ?>
