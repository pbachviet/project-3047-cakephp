<!DOCTYPE html>
<html>
<head>
    <?= $this->Html->charset() ?>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Admin Panel: <?= $this->fetch('title') ?></title>
    <?= $this->Html->meta('icon') ?>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

    <!-- Keep your site look -->
    <?= $this->Html->css(['normalize.min','milligram.min','fonts','cake','dropdown','homepagestyle']) ?>

    <?= $this->fetch('meta') ?>
    <?= $this->fetch('css') ?>

    <!-- Admin overrides LAST -->
    <?= $this->Html->css('admin') ?>

    <?= $this->Html->css('custom') ?>

    <!-- (Optional) safety styles; move to admin.css when stable -->
    <style>
      body.admin {
        min-height: 100vh;
        margin: 0;
        color: #fff;
        background:
          radial-gradient(120% 160% at 15% 0%, #4b4444 0%, #2c2626 45%, #161314 100%),
          linear-gradient(180deg, #161314, #161314);
      }

      .site-header.admin-header {background:#2c2626;height:80px}
      .site-header.admin-header .nav{max-width:1200px;margin:0 auto;padding:0 24px;display:flex;align-items:center;gap:24px;height:80px}
      .site-header.admin-header .logo{display:flex;align-items:center;gap:10px;text-decoration:none}
      .site-header.admin-header .logo img{height:50px;width:auto}
      .site-header.admin-header .cs-ul-wrapper{flex:1}
      .site-header.admin-header .cs-ul{display:flex;align-items:center;justify-content:center;gap:28px;margin:0;padding:0;list-style:none}
      .site-header.admin-header .cs-li-link{display:inline-block;line-height:80px;font-weight:700;font-size:16px;color:#d1d5db;text-decoration:none}
      .site-header.admin-header .cs-li-link:hover{color:#fff}
      .site-header.admin-header .admin-right{margin-left:auto;display:flex;align-items:center;gap:12px}
      .site-header.admin-header .btn-logout{background:#fbbf24;color:#111;border:none;border-radius:6px;padding:8px 12px;font-weight:700}
    </style>
</head>
<body class="admin">
  <div class="site-wrapper" id="admin-root">
    <header class="site-header admin-header">
      <div class="nav">
        <!-- Logo -> public homepage -->
        <a class="logo" href="<?= $this->Url->build('/') ?>">
          <?= $this->Html->image('saltynsnacklogo.png', ['alt'=>'Snack & Bold','width'=>50,'height'=>50]) ?>
          <span class="tag">Snack & Bold</span>
        </a>

        <!-- Admin Menu -->
        <div class="cs-ul-wrapper">
          <ul id="cs-expanded" class="cs-ul" aria-expanded="false">
            <li class="cs-li">
              <?= $this->Html->link('DASHBOARD',
                ['prefix'=>'Admin','controller'=>'Admin','action'=>'index'],
                ['class'=>'cs-li-link']
              ) ?>
            </li>
            <li class="cs-li">
              <?= $this->Html->link('PRODUCTS',
                ['prefix'=>'Admin','controller'=>'Products','action'=>'index'],
                ['class'=>'cs-li-link']
              ) ?>
            </li>
            <li class="cs-li">
              <?= $this->Html->link('INQUIRIES',
                ['prefix'=>'Admin','controller'=>'Inquiries','action'=>'index'],
                ['class'=>'cs-li-link']
              ) ?>
            </li>
          </ul>
        </div>

        <!-- User / Logout -->
        <div class="admin-right">
          <span class="admin-user">
            <i class="fa fa-user-shield"></i>
            <?= h(($user->name ?? $user->email ?? 'Administrator')) ?>
          </span>
          <?= $this->Html->link(
                'LOGOUT',
                ['prefix'=>'Admin','controller'=>'Admin','action'=>'logout'],
                ['class'=>'btn-logout']
          ) ?>
        </div>
      </div>
    </header>

    <main class="main container">
      <?= $this->Flash->render() ?>
      <?= $this->fetch('content') ?>
    </main>



  </div>
</body>
</html>
