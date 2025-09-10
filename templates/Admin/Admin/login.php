<?php
/**
 * @var \App\View\AppView $this
 * @var string $title
 * @var string $description
 */
$this->assign('title', $title ?? 'Admin Login');
?>

<div class="login-page">
  <div class="container">
    <div class="login-form-container">

      <div class="login-header">
        <h1>Welcome Back</h1>
      </div>

      <?= $this->Flash->render() ?>

      <?= $this->Form->create(
        null,
        [
          // Explicitly post to /admin/login (safe even if template path changes)
          'url'          => ['controller' => 'Admin', 'action' => 'login', 'prefix' => 'Admin'],
          'class'        => 'login-form',
          'novalidate'   => false,
          'autocomplete' => 'on'
        ]
      ) ?>

        <div class="form-group">
          <?= $this->Form->control('email', [
            'type'         => 'email',
            'label'        => 'Email *',
            'class'        => 'form-control',
            'required'     => true,
            'placeholder'  => 'Enter your email',
            'autocomplete' => 'email'
          ]) ?>
        </div>

        <div class="form-group">
          <?= $this->Form->control('password', [
            'type'         => 'password',
            'label'        => 'Password *',
            'class'        => 'form-control',
            'required'     => true,
            'placeholder'  => 'Enter your password',
            'autocomplete' => 'current-password'
          ]) ?>
        </div>

        <div class="form-actions">
          <?= $this->Form->button('Login', [
            'type'  => 'submit',
            'class' => 'btn btn-primary btn-block'
          ]) ?>
        </div>

      <?= $this->Form->end() ?>

      <div class="login-footer">
        <!-- If you don’t have these actions yet, keep only the Home link -->
        <!--
        <p>
          <a href="<?= $this->Url->build(['prefix' => 'Admin','controller' => 'Admin', 'action' => 'forgotPassword']) ?>" class="password-link">Forgot password?</a>
          <span class="separator">|</span>
          <a href="<?= $this->Url->build(['prefix' => 'Admin','controller' => 'Admin', 'action' => 'recreatePassword']) ?>" class="password-link">Recreate password</a>
        </p>
        -->
        <!-- Admin-only system: hide register link unless you actually support it -->
        <!-- <p>Don't have an account? <a href="<?= $this->Url->build(['prefix'=>'Admin','controller'=>'Admin','action'=>'register']) ?>">Create one</a></p> -->
        <p><a href="<?= $this->Url->build(['controller' => 'Homepage', 'action' => 'index', 'prefix' => false]) ?>">← Back to Homepage</a></p>
      </div>

    </div>
  </div>
</div>

<style>
/* ---------- Luxury Snack & Bold theme ---------- */
@import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700;800&family=Playfair+Display:wght@600;700&display=swap');

:root{
  --sb-black:#0b0b0b;
  --sb-black-2:#121212;
  --sb-porcelain:#fcfcfd;
  --sb-muted:#6b7280;
  --sb-gold:#d4af37;
  --sb-gold-deep:#b88a1b;
  --sb-gold-glow:rgba(212,175,55,.25);
}

html, body { height: 100%; margin: 0; }

.login-page{
  min-height: 100vh;
  display: flex;
  align-items: center;
  justify-content: center;
  padding: 64px 16px;
  width: auto; left: auto; right: auto;
  margin: 0;
  position: relative;
  isolation: isolate;
}

.login-page::before{
  content: "";
  position: fixed;
  inset: 0;
  z-index: -1;
  background: radial-gradient(
    120% 140% at 20% 0%,
    #a49e9e 0%,
    #423a3a 60%,
    #141212 100%
  );
}

.container{ width:100%; max-width: 980px; }

.login-form-container{
  position:relative;
  width: 560px; max-width:100%;
  margin: 0 auto;
  background: linear-gradient(180deg, #fff, var(--sb-porcelain));
  border-radius: 18px;
  padding: 28px;
  box-shadow:
    0 18px 40px rgba(0,0,0,.45),
    0 1px 0 rgba(255,255,255,.3) inset;
}
.login-form-container::before{
  content:"";
  position:absolute; inset:0; border-radius: 18px;
  padding:1px; background: linear-gradient(135deg, #fff0 0%, #ffd773 40%, var(--sb-gold) 60%, #fff0 100%);
  -webkit-mask: linear-gradient(#000 0 0) content-box, linear-gradient(#000 0 0);
  -webkit-mask-composite: xor; mask-composite: exclude;
  pointer-events:none;
}

.login-header{ text-align:center; margin-bottom: 18px; }
.login-header h1{
  font-family: "Playfair Display", serif;
  font-weight:700; letter-spacing:.2px;
  font-size: 30px; color:#111;
  margin: 4px 0 0;
}

label{ display:block; margin:0 0 8px; font-weight:700; color:#121212; }
.form-group{ margin-bottom:16px; }
.form-control{
  width:100%;
  padding: 12px 14px;
  border:1.5px solid #e6e7ea;
  border-radius: 12px;
  background:#fff;
  font-size: 15px; color:#111;
  transition: border-color .2s, box-shadow .2s, transform .05s;
}
.form-control:focus{
  outline: none;
  border-color: var(--sb-gold);
  box-shadow: 0 0 0 4px var(--sb-gold-glow);
}

.form-actions{ margin-top: 8px; }

.btn{
  display:flex; align-items:center; justify-content:center; width:100%;
  min-height: 50px; border:0; border-radius: 12px; cursor:pointer;
  font-weight:800; letter-spacing:.45px; text-transform: uppercase;
  transition: transform .08s ease, box-shadow .2s ease, filter .2s ease;
}
.btn-primary{
  color:#141414;
  background-image: linear-gradient(180deg, #f9e8a6 0%, #e3c459 20%, var(--sb-gold) 55%, var(--sb-gold-deep) 100%);
  box-shadow: 0 14px 28px rgba(212,175,55,.32), 0 1px 0 rgba(255,255,255,.4) inset;
}
.btn-primary:hover{ filter: brightness(.97); transform: translateY(-1px); }
.btn-primary:active{ transform: translateY(0); }
.btn-primary:focus{ outline: none; box-shadow: 0 0 0 4px var(--sb-gold-glow); }

.login-footer{
  text-align:center; margin-top: 18px; padding-top: 16px;
  border-top:1px solid #eceef2; color: var(--sb-muted); font-size: 14px;
}

.password-links{ display:flex; gap:10px; align-items:center; font-weight:700; }
.separator{ color:#d0d3d8; }
.password-link, .login-footer a{ color: var(--sb-gold-deep); text-decoration:none; }
.password-link:hover, .login-footer a:hover{ color: var(--sb-gold); text-decoration: underline; }

@media (max-width: 520px){
  .login-form-container{ padding:22px; }
  .login-header h1{ font-size:26px; }
}
</style>
