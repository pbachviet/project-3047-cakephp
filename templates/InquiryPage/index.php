<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Inquiry $inquiry
 * @var string $recaptchaSiteKey
 */
$this->assign('title', 'Contact us');
echo $this->Flash->render();
?>

<style>
  :root{
    --gold:#c5a200;
    --gold-dark:#9a7b00;
    --ink:#1d1d1f;
    --muted:#666;
    --bg:#f7f7f7;
    --card:#ffffff;
  }
  body{background:var(--bg); font-family:-apple-system,BlinkMacSystemFont,"Segoe UI",Roboto,Helvetica,Arial,sans-serif;}
  .page-wrap{max-width:1100px; margin:48px auto 84px; padding:0 20px;}
  .grid{display:grid; grid-template-columns: 1.1fr .9fr; gap:28px;}
  @media (max-width: 980px){ .grid{grid-template-columns:1fr} }

  .card{background:var(--card); border-radius:16px; box-shadow:0 14px 36px rgba(0,0,0,.12); padding:32px 36px;}
  .card h2{margin:0 0 18px; text-align:center; font-size:26px; color:var(--ink);}

  .form-label{font-weight:600; color:#333; margin:16px 0 8px; display:block;}
  .form-control{width:100%; padding:12px 14px; border:1px solid #e4e4e4; border-radius:10px; font-size:15px;
    transition:border-color .25s, box-shadow .25s; background:#fff;}
  .form-control:focus{border-color:var(--gold); outline:none; box-shadow:0 0 0 3px rgba(197,162,0,.15)}
  textarea.form-control{min-height:130px; resize:vertical}

  .recaptcha{margin:20px 0 10px; display:flex; justify-content:center;}

  .actions{display:flex; justify-content:center; margin-top:10px}
  .btn {
    min-width: 220px;
    height: 48px; /* fixed height for perfect centering */
    padding: 0 26px;
    border: none;
    border-radius: 50px;
    font-size: 16px;
    font-weight: 700;
    letter-spacing: 0.6px;
    color: #fff;
    background: linear-gradient(135deg, #d4af37 0%, #c5a200 50%, #b58e00 100%);
    box-shadow: 0 6px 18px rgba(197,162,0,0.35);
    cursor: pointer;
    transition: all 0.3s ease;

    /* Flex center fix */
    display: flex;
    align-items: center;
    justify-content: center;
    text-align: center;
  }
  .btn:hover {
    background: linear-gradient(135deg, #e0c14d 0%, #caa500 50%, #9a7b00 100%);
    box-shadow: 0 8px 20px rgba(197,162,0,0.45);
    transform: translateY(-2px);
  }
  .btn:active {
    transform: translateY(1px);
    box-shadow: 0 4px 12px rgba(197,162,0,0.3);
  }

  /* Company info */
  .info-item{display:flex; gap:12px; margin:14px 0; color:#2a2a2a}
  .info-item .icon{width:36px; height:36px; border-radius:10px;
    background:#f2f0e6; display:flex; align-items:center; justify-content:center;
    font-weight:700; color:var(--gold);}
  .info-item .text b{display:block; color:#222}
  .muted{color:var(--muted)}
  .divider{height:1px; background:#eee; margin:16px 0}
  .badge{display:inline-block; background:#fff6cc; color:#7a6200;
    padding:6px 10px; border-radius:999px; font-weight:600; font-size:12px;
    border:1px solid #ffe98b;}
  .info-item a{color:var(--ink); text-decoration:none}
  .info-item a:hover{text-decoration:underline; color:var(--gold-dark)}
</style>

<div class="page-wrap">
  <div class="grid">
    <!-- Contact form -->
    <div class="card">
      <h2>Contact Us</h2>

      <?= $this->Form->create($inquiry, ['url' => ['action' => 'index']]) ?>

        <label class="form-label">Your name</label>
        <?= $this->Form->control('user_name', [
            'label' => false,
            'placeholder' => 'Enter your name',
            'class' => 'form-control'
        ]) ?>

        <label class="form-label">Phone Number</label>
        <?= $this->Form->control('phonenumber', [
            'label' => false,
            'placeholder' => 'Enter your phone number',
            'class' => 'form-control'
        ]) ?>

        <label class="form-label">Email Address</label>
        <?= $this->Form->control('email', [
            'label' => false,
            'placeholder' => 'Enter your email address',
            'class' => 'form-control'
        ]) ?>

        <label class="form-label">Message</label>
        <?= $this->Form->control('message', [
            'type' => 'textarea',
            'label' => false,
            'placeholder' => 'Write your message here...',
            'class' => 'form-control',
            'maxlength' => 150,
        ]) ?>

        <div class="recaptcha">
          <div class="g-recaptcha" data-sitekey="<?= h($recaptchaSiteKey) ?>"></div>
        </div>


        <div class="actions">
          <button type="submit" class="btn">SUBMIT</button>
        </div>

      <?= $this->Form->end() ?>
    </div>

    <!-- Company information -->
    <div class="card">
      <h2>Snack &amp; Bold</h2>

      <div class="info-item">
        <div class="icon">🏢</div>
        <div class="text">
          <b>Head Office</b>
          18 Chancellor Walk, Melbourne VIC 3000<br>
          Level 7, Suite 702
        </div>
      </div>

      <div class="info-item">
        <div class="icon">☎️</div>
        <div class="text">
          <b>Phone</b>
          <a href="tel:+61390001234">+61 3 9000 1234</a><br>
          <span class="muted">Mon–Fri, 9:00–17:30 AEST</span>
        </div>
      </div>

      <div class="info-item">
        <div class="icon">✉️</div>
        <div class="text">
          <b>Email</b>
          <a href="mailto:hello@snackandbold.example">hello@snackandbold.example</a>
        </div>
      </div>

      <div class="divider"></div>

      <div class="info-item">
        <div class="icon">🕒</div>
        <div class="text">
          <b>Store Hours</b>
          Mon–Thu: 10:00–20:00<br>
          Fri–Sun: 10:00–22:00
        </div>
      </div>

      <div class="divider"></div>

      <div class="info-item">
        <div class="icon">🧾</div>
        <div class="text">
          <b>ABN</b>
          12 345 678 910
        </div>
      </div>

      <div class="contact-map">
        <iframe
          src="https://www.google.com/maps/embed/v1/place?q=Monash+University+Clayton+Campus&key=AIzaSyBle8eQN8Re8p-0K-fO-pJElzR2SPdLN88"
          width="100%" height="400" frameborder="0" style="border:0;" allowfullscreen>
        </iframe>
      </div>

    </div>
  </div>
</div>

<!-- ✅ Google reCAPTCHA script -->
<script src="https://www.google.com/recaptcha/api.js" async defer></script>


<script>
    const messageInput = document.querySelector('textarea[name="message"]');
    const info = document.createElement('small');
    info.className = 'muted';
    messageInput.parentNode.appendChild(info);

    messageInput.addEventListener('input', () => {
        const len = messageInput.value.length;
        info.textContent = `${len}/150 characters`;
    });
</script>
