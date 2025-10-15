<?php
/**
 * Admin Dashboard
 *
 * @var \App\View\AppView $this
 */
$this->assign('title', 'Admin Dashboard'); 

$email = $this->Identity?->get('email') ?? 'Administrator';

$productsCount  = isset($productsCount)  ? (int)$productsCount  : null;
$inquiriesCount = isset($inquiriesCount) ? (int)$inquiriesCount : null;
$salesTotal     = isset($salesTotal)     ? (float)$salesTotal   : null;
$itemsSold      = isset($itemsSold)      ? (int)$itemsSold      : null;
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title><?= h($this->fetch('title')) ?></title>
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">

  <style>
    :root{
      --gold: #eab308;           
      --gold-dark:#a16207;       
      --ink:#0f0f0f;            
      --ink-2:#191919;          
      --muted:#b6b6b6;          
      --ring:rgba(234,179,8,.35);
      --white:#fff;
    }
    
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
    }
    
    html, body {
      height: 100%;
      margin: 0;
      padding: 0;
    }
    
    body.admin-dashboard{
      display: flex;
      flex-direction: column;
      min-height: 100vh;
      margin: 0;
      padding: 0;
      color: var(--white);
      background:
        radial-gradient(120% 160% at 15% 0%, #4b4444 0%, #2c2626 45%, #161314 100%),
        linear-gradient(180deg, #161314, #161314);
      background-attachment: fixed;
      font-family: ui-sans-serif, system-ui, -apple-system, Segoe UI, Roboto, "Helvetica Neue", Arial, "Noto Sans", "Apple Color Emoji","Segoe UI Emoji";
    }
    
    .wrap{
      flex: 1;
      max-width: 1100px;
      margin: 0 auto;
      padding: 48px 20px 20px 20px;
    }
    
    .badge-pill{
      display: inline-flex;
      align-items: center;
      gap: .5rem;
      background: linear-gradient(180deg, var(--gold), var(--gold-dark));
      color: #0a0a0a;
      font-weight: 700;
      border-radius: 999px;
      padding: .35rem .85rem;
      font-size: .85rem;
      letter-spacing: .02em;
      box-shadow: 0 0 0 .18rem var(--ring), 0 .6rem 2rem rgba(0,0,0,.35);
    }
    
    .hero{
      background: rgba(255,255,255,.03);
      border: 1px solid rgba(255,255,255,.06);
      border-radius: 20px;
      padding: 28px 26px;
      backdrop-filter: blur(6px);
      box-shadow: 0 .6rem 2rem rgba(0,0,0,.35);
      margin-top: 14px;
    }
    .hero h1{
      margin: 10px 0 6px 0;
      font-size: 2.1rem;
      letter-spacing: .01em;
    }
    .hero p{
      margin: 0;
      color: var(--muted);
      font-size: 1rem;
    }
    
    .grid{
      margin-top: 22px;
      display: grid;
      grid-template-columns: repeat(12, 1fr);
      gap: 18px;
      padding-bottom: 20px;
    }
    .col-4{ grid-column: span 4; }
    @media (max-width: 900px){
      .col-4{ grid-column: span 12; }
    }
    
    .card{
      background: rgba(255,255,255,.035);
      border: 1px solid rgba(255,255,255,.07);
      border-radius: 18px;
      padding: 18px 18px 16px 18px;
      position: relative;
      transition: transform .25s ease, box-shadow .25s ease, border-color .25s ease;
    }
    .card:hover{
      transform: translateY(-4px);
      border-color: rgba(234,179,8,.55);
      box-shadow: 0 .9rem 2.2rem rgba(0,0,0,.45), 0 0 0 .20rem var(--ring);
    }
    .card .icon{
      width: 44px;
      height: 44px;
      border-radius: 12px;
      background: linear-gradient(180deg, var(--gold), var(--gold-dark));
      display: inline-flex;
      align-items: center;
      justify-content: center;
      color: #111;
      box-shadow: 0 2px 8px rgba(0,0,0,.35);
      margin-bottom: 10px;
      font-size: 1.1rem;
    }
    .card h3 {
      margin: 6px 0 6px 0;
      font-size: 1.15rem;
      letter-spacing: .01em;
      color: var(--white);
    }
    .card p{
      color: var(--muted);
      margin: 0 0 14px 0;
      font-size: .95rem;
      min-height: 2.3em;
    }
    .card a.btn{
      display: inline-flex;
      align-items: center;
      gap: .55rem;
      color: #0c0c0c;
      background: linear-gradient(180deg, var(--gold), var(--gold-dark));
      border-radius: 999px;
      padding: .55rem .9rem;
      font-weight: 700;
      text-decoration: none;
      border: 0;
      box-shadow: 0 0 0 .18rem var(--ring);
    }
    .card a.btn:hover{ filter: brightness(1.04); }
    
    .stat{
      position: absolute;
      right: 12px;
      top: 12px;
      font-size: .80rem;
      color: #0a0a0a;
      font-weight: 800;
      background: linear-gradient(180deg, var(--gold), var(--gold-dark));
      padding: .25rem .55rem;
      border-radius: 10px;
      box-shadow: 0 2px 8px rgba(0,0,0,.3);
    }
  </style>
</head>

<body class="admin-dashboard">
  <div class="wrap">

    <!-- Header pill -->
    <span class="badge-pill">
      <i class="fa-solid fa-shield-halved"></i> Admin Console
    </span>

    <!-- Welcome / intro -->
    <div class="hero" style="margin-top:14px;">
      <h1>Welcome back, <?= h($email) ?>.</h1>
      <p>Manage your catalog and incoming inquiries with a streamlined, elegant workspace.</p>
    </div>

    <!-- Action cards -->
    <div class="grid">

      <!-- Products -->
      <div class="col-4">
        <div class="card">
          <?php if ($productsCount !== null): ?>
            <span class="stat"><?= $this->Number->format($productsCount) ?></span>
          <?php endif; ?>
          <div class="icon"><i class="fa-solid fa-cube"></i></div>
          <h3>Manage Products</h3>
          <p>Create, update, and organize items in your storefront.</p>
          <?= $this->Html->link(
            'Go to Products <i class="fa-solid fa-arrow-right-long"></i>',
            ['prefix' => 'Admin', 'controller' => 'Products', 'action' => 'index'],
            ['class' => 'btn', 'escapeTitle' => false]
          ) ?>
        </div>
      </div>

      <!-- Inquiries -->
      <div class="col-4">
        <div class="card">
          <?php if ($inquiriesCount !== null): ?>
            <span class="stat"><?= $this->Number->format($inquiriesCount) ?></span>
          <?php endif; ?>
          <div class="icon"><i class="fa-solid fa-envelope-open-text"></i></div>
          <h3>View Inquiries</h3>
          <p>See the latest submissions and get back to customers quickly.</p>
          <?= $this->Html->link(
            'Open Inquiries <i class="fa-solid fa-arrow-right-long"></i>',
            ['prefix' => 'Admin', 'controller' => 'Inquiries', 'action' => 'index'],
            ['class' => 'btn', 'escapeTitle' => false]
          ) ?>
        </div>
      </div>

      <!-- Users -->
      <div class="col-4">
        <div class="card">
          <?php if (isset($usersCount) && $usersCount !== null): ?>
            <span class="stat"><?= $this->Number->format($usersCount) ?></span>
          <?php endif; ?>
          <div class="icon"><i class="fa-solid fa-user-shield"></i></div>
          <h3>Manage Users</h3>
          <p>Create, edit, and manage admin accounts.</p>
          <?= $this->Html->link(
            'Open Users <i class="fa-solid fa-arrow-right-long"></i>',
            ['prefix' => 'Admin', 'controller' => 'AdminUsers', 'action' => 'index'],
            ['class' => 'btn', 'escapeTitle' => false]
          ) ?>
        </div>
      </div>

      <!-- Content Blocks -->
      <div class="col-4">
        <div class="card">
          <div class="icon"><i class="fa-solid fa-layer-group"></i></div>
          <h3>Manage Content</h3>
          <p>Create and edit content blocks for pages and sections.</p>
          <?= $this->Html->link(
            'Content Blocks',
            ['prefix' => 'Admin', 'controller' => 'ContentBlocks', 'action' => 'index'],
            ['class' => 'btn']
          ) ?>
        </div>
      </div>

      <!-- Orders -->
      <div class="col-4">
        <div class="card">
          <div class="icon"><i class="fa-solid fa-bag-shopping"></i></div>
          <h3>Manage Orders</h3>
          <p>Track and process customer orders efficiently.</p>
          <?= $this->Html->link(
            'View Orders <i class="fa-solid fa-arrow-right-long"></i>',
            ['prefix' => 'Admin', 'controller' => 'Orders', 'action' => 'index'],
            ['class' => 'btn', 'escapeTitle' => false]
          ) ?>
        </div>
      </div>

      <!-- Sales Reports -->
      <div class="col-4">
        <div class="card">
          <?php if ($salesTotal !== null && $itemsSold !== null): ?>
            <span class="stat">$<?= $this->Number->format($salesTotal, ['places' => 0]) ?></span>
          <?php endif; ?>
          <div class="icon"><i class="fa-solid fa-chart-line"></i></div>
          <h3>Sales Reports</h3>
          <p>View revenue trends and total quantities sold.</p>
          <?php if ($itemsSold !== null): ?>
            <p><strong><?= $this->Number->format($itemsSold) ?></strong> items sold</p>
          <?php endif; ?>
          <?= $this->Html->link(
            'View Reports <i class="fa-solid fa-arrow-right-long"></i>',
            ['prefix' => 'Admin', 'controller' => 'Reports', 'action' => 'sales'],
            ['class' => 'btn', 'escapeTitle' => false]
          ) ?>
        </div>
      </div>

      <!-- Logout -->
      <div class="col-4">
        <div class="card">
          <div class="icon"><i class="fa-solid fa-right-from-bracket"></i></div>
          <h3>Sign Out</h3>
          <p>End your session securely when you’re finished.</p>
          <?= $this->Html->link(
            'Logout',
            ['prefix' => 'Admin', 'controller' => 'Admin', 'action' => 'logout'],
            ['class' => 'btn', 'escapeTitle' => false]
          ) ?>
        </div>
      </div>

    </div>
  </div>
</body>
</html>
