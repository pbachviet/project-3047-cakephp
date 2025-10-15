<?php
/**
 * @var \App\View\AppView $this
 * @var float $totalSales
 * @var int $itemsSold
 * @var array $monthlyData
 * @var array|null $user
 */
$this->assign('title', 'Sales Reports');

$userEmail = $user['email'] ?? 'Administrator';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title><?= h($this->fetch('title')) ?> | Admin</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        :root {
            --gold: #facc15;
            --gold-dark: #ca8a04;
            --bg-start: #141414;
            --bg-end: #1f1f1f;
            --card-bg: rgba(255, 255, 255, 0.05);
            --border: rgba(255, 255, 255, 0.08);
            --text-light: #f5f5f5;
            --text-muted: #b0b0b0;
            --ring: rgba(234,179,8,.4);
        }
        
        /* GLOBAL */
        html, body {
            margin: 0;
            padding: 0;
            width: 100%;
            min-height: 100%;
            background: linear-gradient(135deg, var(--bg-start), var(--bg-end)) fixed;
            color: var(--text-light);
            font-family: "Inter", "Segoe UI", Arial, sans-serif;
            overflow-x: hidden;
        }
        
        body {
            display: flex;
            flex-direction: column;
        }
        
        /* NAVBAR */
        .navbar {
            padding: .6rem 1rem;
            background-color: rgba(0, 0, 0, 0.85);
            border-bottom: 1px solid var(--border);
        }
        .navbar-brand {
            font-weight: 600;
        }
        .navbar-text {
            color: #fff;
        }
        .navbar .btn-outline-light {
            color: #fff;
            border-color: #fff;
            transition: all .25s ease;
        }
        .navbar .btn-outline-light:hover {
            background-color: var(--gold);
            border-color: var(--gold);
            color: #0a0a0a;
        }
        
        /* Remove blue focus outlines */
        button:focus, button:active,
        a.btn:focus, a.btn:active,
        *:focus {
            outline: none !important;
            box-shadow: none !important;
        }
        
        /* HEADER */
        .header {
            width: 100%;
            padding: 40px 20px 20px;
            text-align: center;
        }
        .header h1 {
            font-size: 2.6rem;
            margin: 0;
            background: linear-gradient(90deg, var(--gold), var(--gold-dark));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }
        .header p {
            margin: 10px 0 0;
            color: var(--text-muted);
            font-size: 1rem;
        }
        
        /* STATS */
        .stats {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            gap: 30px;
            padding: 30px 40px;
        }
        .stat-card {
            flex: 1;
            min-width: 260px;
            max-width: 300px;
            background: var(--card-bg);
            border-radius: 20px;
            padding: 28px 36px;
            text-align: center;
            backdrop-filter: blur(10px);
            box-shadow: 0 10px 35px rgba(0,0,0,0.35);
            border: 1px solid var(--border);
            transition: transform .3s ease, box-shadow .3s ease;
        }
        .stat-card:hover {
            transform: translateY(-6px);
            box-shadow: 0 14px 45px rgba(0,0,0,0.45);
        }
        .stat-icon {
            font-size: 1.8rem;
            color: var(--gold);
            margin-bottom: 10px;
        }
        .stat-card h2 {
            font-size: 2rem;
            margin: 6px 0;
            background: linear-gradient(180deg, var(--gold), var(--gold-dark));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }
        .stat-card p {
            color: var(--text-muted);
            font-size: 0.95rem;
        }
        
        /* CHART CARD */
        .chart-card {
            width: 100%;
            max-width: 950px;
            margin: 0 auto 50px;
            background: var(--card-bg);
            border-radius: 24px;
            padding: 35px 30px 45px;
            box-shadow: 0 10px 35px rgba(0,0,0,0.35);
            border: 1px solid var(--border);
            backdrop-filter: blur(10px);
        }
        
        canvas {
            width: 100% !important;
            height: 400px !important;
        }
        
        /* BACK BUTTON */
        .btn-back {
            display: inline-block;
            margin: 0 auto 60px;
            text-decoration: none;
            background: linear-gradient(90deg, var(--gold), var(--gold-dark));
            color: #0a0a0a;
            padding: .75rem 1.6rem;
            border-radius: 999px;
            font-weight: 600;
            font-size: 0.95rem;
            box-shadow: 0 0 0 .18rem var(--ring);
            transition: all .25s ease;
            text-align: center;
        }
        .btn-back:hover {
            filter: brightness(1.15);
            transform: scale(1.05);
        }
        
        /* Prevent bottom blue rectangle / layout shift */
        .main-content {
            flex: 1 0 auto;
            background: transparent;
            padding-bottom: 20px;
        }
        footer {
            display: none;
        }
    </style>
</head>

<body>

<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
  <div class="container-fluid">
    <a class="navbar-brand" href="<?= $this->Url->build(['prefix'=>'Admin','controller'=>'Admin','action'=>'index']) ?>">
      <i class="fa-solid fa-arrow-left"></i> Back To Admin Panel
    </a>
    <div class="navbar-nav ms-auto">
      <span class="navbar-text me-3">
        <i class="fas fa-user-circle me-1"></i>
        <?= h($userEmail) ?>
      </span>
      <a href="<?= $this->Url->build(['controller' => 'Admin', 'action' => 'logout']) ?>"
         class="btn btn-outline-light btn-sm">
        <i class="fas fa-sign-out-alt me-1"></i> Logout
      </a>
    </div>
  </div>
</nav>

<div class="header">
    <h1><i class="fa-solid fa-chart-line"></i> Sales Report</h1>
    <p>Comprehensive overview of your revenue and performance metrics.</p>
</div>

<div class="stats">
    <div class="stat-card">
        <i class="fa-solid fa-sack-dollar stat-icon"></i>
        <h2>$<?= $this->Number->format($totalSales, ['places' => 2]) ?></h2>
        <p>Total Sales</p>
    </div>
    <div class="stat-card">
        <i class="fa-solid fa-cubes stat-icon"></i>
        <h2><?= $this->Number->format($itemsSold) ?></h2>
        <p>Items Sold</p>
    </div>
</div>

<div class="chart-card">
    <canvas id="salesChart"></canvas>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
const ctx = document.getElementById('salesChart');
const chartData = {
  labels: <?= json_encode(array_column($monthlyData, 'month')) ?>,
  datasets: [{
    label: 'Monthly Sales ($)',
    data: <?= json_encode(array_column($monthlyData, 'sales')) ?>,
    borderColor: '#facc15',
    backgroundColor: 'rgba(234,179,8,0.25)',
    borderWidth: 3,
    tension: 0.35,
    fill: true,
    pointRadius: 5,
    pointHoverRadius: 7,
    pointBackgroundColor: '#facc15',
    pointBorderColor: '#0a0a0a'
  }]
};

new Chart(ctx, {
  type: 'line',
  data: chartData,
  options: {
    responsive: true,
    maintainAspectRatio: false,
    interaction: { mode: 'index', intersect: false },
    plugins: {
      legend: { labels: { color: '#f5f5f5', font: { size: 13 } } },
      tooltip: {
        backgroundColor: '#222',
        titleColor: '#fff',
        bodyColor: '#facc15',
        borderColor: '#facc15',
        borderWidth: 1
      }
    },
    scales: {
      y: {
        ticks: { color: '#f5f5f5' },
        grid: { color: 'rgba(255,255,255,0.07)' }
      },
      x: {
        ticks: { color: '#f5f5f5' },
        grid: { display: false }
      }
    },
    animations: {
      tension: { duration: 1500, easing: 'easeOutElastic' },
      y: { duration: 800, easing: 'easeOutQuart' }
    }
  }
});
</script>
</body>
</html>
