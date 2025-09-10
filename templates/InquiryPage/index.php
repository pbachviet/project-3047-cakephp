<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Inquiry $inquiry
 * @var \Cake\Collection\CollectionInterface|string[] $users
 * @var \Cake\Core\Configure;
 */

use Cake\Core\Configure;

?>

<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow-sm">
                <div class="card-header bg-primary text-white">
                    <h4 class="mb-0"><?= __('Contact us') ?></h4>
                </div>
                <div class="card-body">
                    <?= $this->Form->create($inquiry, ['class' => 'needs-validation', 'novalidate' => true]) ?>
                    <fieldset>
                        <div class="mb-3">
                            <?= $this->Form->control('user_name', [
                                'label' => 'Your name',
                                'class' => 'form-control',
                                'placeholder' => 'Enter your name'
                            ]) ?>
                        <div class="mb-3">
                            <?= $this->Form->control('phonenumber', [
                                'label' => 'Phone Number',
                                'class' => 'form-control',
                                'placeholder' => 'Enter your phone number'
                            ]) ?>
                        </div>
                        <div class="mb-3">
                            <?= $this->Form->control('email', [
                                'label' => 'Email Address',
                                'class' => 'form-control',
                                'placeholder' => 'Enter your email'
                            ]) ?>
                        </div>
                        <div class="mb-3">
                            <?= $this->Form->control('message', [
                                'label' => 'Message',
                                'type' => 'textarea',
                                'class' => 'form-control',
                                'placeholder' => 'Write your message here...',
                                'rows' => 5
                            ]) ?>
                        </div>
                    </fieldset>
                    <div class="d-grid">
                        <div class = "g-recaptcha" data-sitekey="<?=Configure::read('Recaptcha.SiteKey')?>"></div>
                        <?= $this->Form->button(__('Submit'), ['class' => 'btn btn-primary btn-lg']) ?>
                    </div>
                    <?= $this->Form->end() ?>
                </div>

            </div>
        </div>
    </div>
</div>



<!--<div class = "g-recaptcha" data-sitekey="--><?php //=Configure::read('Recaptcha.SiteKey')?><!--"></div>-->

<!-- Bootstrap 5 JS & dependencies -->
<!-- Bootstrap 5 JS & dependencies -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://www.google.com/recaptcha/api.js"></script>
<style>
    label {
        color: black;
    }
</style>
