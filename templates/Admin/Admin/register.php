<?php
$this->assign('title', 'Create Admin Account');
?>

<div class="login-page">
  <div class="container">
    <div class="login-form-container">

      <div class="login-header">
        <h1>Create your admin account</h1>
        <p style="margin:6px 0 0; color:#6b7280; font-weight:600">Use your work email and a strong password.</p>
      </div>

      <?= $this->Flash->render() ?>

      <?= $this->Form->create(null, [
        'url' => ['prefix'=>'Admin','controller'=>'Admin','action'=>'register'],
        'class' => 'login-form', 'novalidate' => true, 'autocomplete' => 'off'
      ]) ?>

        <div class="form-group">
          <?= $this->Form->control('email', [
            'type'=>'email','label'=>'Email *','class'=>'form-control',
            'required'=>true,'placeholder'=>'admin@example.com','autocomplete'=>'email'
          ]) ?>
        </div>

        <div class="form-group">
          <?= $this->Form->control('password', [
            'type'=>'password','label'=>'Password *','class'=>'form-control',
            'required'=>true,'placeholder'=>'At least 8 characters','autocomplete'=>'new-password','minlength'=>8
          ]) ?>
        </div>

        <div class="form-group">
          <?= $this->Form->control('confirm_password', [
            'type'=>'password','label'=>'Confirm Password *','class'=>'form-control',
            'required'=>true,'placeholder'=>'Re-enter password','autocomplete'=>'new-password','minlength'=>8
          ]) ?>
        </div>

        <?php if (env('ADMIN_SIGNUP_KEY')): ?>
          <div class="form-group">
            <?= $this->Form->control('invite_key', [
              'type'=>'text','label'=>'Invite Code *','class'=>'form-control','required'=>true,'placeholder'=>'Enter invite code'
            ]) ?>
          </div>
        <?php endif; ?>

        <div class="form-actions">
          <?= $this->Form->button('Create account', ['class'=>'btn btn-primary btn-block']) ?>
        </div>

      <?= $this->Form->end() ?>

      <div class="login-footer">
        <p>Already have an account? <a class="password-link" href="<?= $this->Url->build(['prefix'=>'Admin','controller'=>'Admin','action'=>'login']) ?>">Log in</a></p>
        <p><a href="<?= $this->Url->build(['controller'=>'Homepage','action'=>'index','prefix'=>false]) ?>">← Back to Homepage</a></p>
      </div>

    </div>
  </div>
</div>

<style>
/* Reuse Snack & Bold theme (same as your login) */
@import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700;800&family=Playfair+Display:wght@600;700&display=swap');
:root{ --sb-black:#0b0b0b; --sb-porcelain:#fcfcfd; --sb-muted:#6b7280; --sb-gold:#d4af37; --sb-gold-deep:#b88a1b; --sb-gold-glow:rgba(212,175,55,.25); }
html,body{height:100%;margin:0}
.login-page{min-height:100vh;display:flex;align-items:center;justify-content:center;padding:64px 16px;position:relative;isolation:isolate}
.login-page::before{content:"";position:fixed;inset:0;z-index:-1;background:radial-gradient(120% 140% at 20% 0%,#a49e9e 0%,#423a3a 60%,#141212 100%)}
.container{width:100%;max-width:980px}
.login-form-container{position:relative;width:560px;max-width:100%;margin:0 auto;background:linear-gradient(180deg,#fff,var(--sb-porcelain));border-radius:18px;padding:28px;box-shadow:0 18px 40px rgba(0,0,0,.45),0 1px 0 rgba(255,255,255,.3) inset}
.login-form-container::before{content:"";position:absolute;inset:0;border-radius:18px;padding:1px;background:linear-gradient(135deg,#fff0 0%,#ffd773 40%,var(--sb-gold) 60%,#fff0 100%);-webkit-mask:linear-gradient(#000 0 0) content-box,linear-gradient(#000 0 0);-webkit-mask-composite:xor;mask-composite:exclude;pointer-events:none}
.login-header{text-align:center;margin-bottom:18px}
.login-header h1{font-family:"Playfair Display",serif;font-weight:700;letter-spacing:.2px;font-size:30px;color:#111;margin:4px 0 0}
label{display:block;margin:0 0 8px;font-weight:700;color:#121212}
.form-group{margin-bottom:16px}
.form-control{width:100%;padding:12px 14px;border:1.5px solid #e6e7ea;border-radius:12px;background:#fff;font-size:15px;color:#111;transition:border-color .2s,box-shadow .2s,transform .05s}
.form-control:focus{outline:none;border-color:var(--sb-gold);box-shadow:0 0 0 4px var(--sb-gold-glow)}
.form-actions{margin-top:8px}
.btn{display:flex;align-items:center;justify-content:center;width:100%;min-height:50px;border:0;border-radius:12px;cursor:pointer;font-weight:800;letter-spacing:.45px;text-transform:uppercase;transition:transform .08s ease,box-shadow .2s ease,filter .2s ease}
.btn-primary{color:#141414;background-image:linear-gradient(180deg,#f9e8a6 0%,#e3c459 20%,var(--sb-gold) 55%,var(--sb-gold-deep) 100%);box-shadow:0 14px 28px rgba(212,175,55,.32),0 1px 0 rgba(255,255,255,.4) inset}
.btn-primary:hover{filter:brightness(.97);transform:translateY(-1px)}
.btn-primary:active{transform:translateY(0)}
.btn-primary:focus{outline:none;box-shadow:0 0 0 4px var(--sb-gold-glow)}
.login-footer{text-align:center;margin-top:18px;padding-top:16px;border-top:1px solid #eceef2;color:var(--sb-muted);font-size:14px}
.password-link,.login-footer a{color:var(--sb-gold-deep);text-decoration:none}
.password-link:hover,.login-footer a:hover{color:var(--sb-gold);text-decoration:underline}
@media (max-width:520px){.login-form-container{padding:22px}.login-header h1{font-size:26px}}
</style>
