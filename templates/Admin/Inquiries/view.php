<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Inquiry $inquiry
 */
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <?= $this->Html->charset() ?>
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Inquiry • <?= h($inquiry->user_name ?? $inquiry->email ?? ('#' . $inquiry->id)) ?></title>
    <?= $this->Html->css(['normalize.min','milligram.min','fonts','cake']) ?>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css"/>

    <style>
        :root{
            --bg-1:#141212;
            --chrome:#1b1717cc;
            --panel:#ffffff;
            --ink:#0f1115;
            --muted:#6b6b6b;
            --line:#ece9e6;
            --gold:#eab308;
            --gold-2:#a16207;
            --danger:#ef4444;
            --shadow:0 10px 30px rgba(0,0,0,.35);
            --radius:18px;
        }
        html,body{
            min-height:100%;
            background: radial-gradient(120% 160% at 20% 0%, #a49e9e 0%, #423a3a 60%, #141212 100%);
            font-family: ui-sans-serif, system-ui, -apple-system, Segoe UI, Roboto, "Helvetica Neue", Arial;
            color:#f4f4f4;
        }
        .page{max-width:1100px;margin:48px auto 72px;padding:0 20px;}
        .crumbs{color:#d8d6d2;margin-bottom:18px;font-size:.95rem}
        .crumbs a{color:#d8d6d2;text-decoration:none}
        .crumbs a:hover{color:#fff}

        .card{background:var(--chrome);border:1px solid #2b2525;border-radius:var(--radius);box-shadow:var(--shadow);overflow:hidden}
        .card-head{display:flex;align-items:center;justify-content:space-between;padding:20px 24px;border-bottom:1px solid rgba(255,255,255,.06);background:linear-gradient(180deg, rgba(234,179,8,.08), transparent)}
        .title{display:flex;align-items:center;gap:12px}
        .badge{display:inline-flex;align-items:center;gap:6px;padding:6px 10px;border-radius:999px;background:rgba(234,179,8,.1);color:var(--gold);border:1px solid rgba(234,179,8,.25);font-weight:700}
        .card-head h1{margin:0;font-size:1.55rem;font-weight:800}
        .head-actions{display:flex;gap:10px;flex-wrap:wrap}
        .btn{display:inline-flex;align-items:center;gap:8px;padding:9px 14px;border-radius:12px;border:1px solid rgba(255,255,255,.12);color:#fff;text-decoration:none;background:rgba(255,255,255,.06);transition:.18s ease;font-weight:700}
        .btn:hover{transform:translateY(-1px)}
        .btn--gold{background:linear-gradient(180deg,var(--gold),var(--gold-2));border-color:transparent;color:#1b160c}
        .btn--danger{background:linear-gradient(180deg,#ef4444,#b91c1c);border-color:transparent;color:#fff}

        .panel{background:var(--panel);color:var(--ink);padding:26px}
        .grid{display:grid;gap:26px;grid-template-columns: 1.1fr .9fr}
        @media(max-width:980px){.grid{grid-template-columns:1fr}}

        .kv{display:grid;grid-template-columns: 160px 1fr;gap:10px;padding:12px 0;border-bottom:1px dashed var(--line)}
        .kv:last-child{border-bottom:none}
        .kv strong{color:#1e1f23;font-weight:800}
        .kv div{color:#222}
        .mono{font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, "Liberation Mono", "Courier New", monospace}
        .pill{display:inline-block;padding:.2rem .55rem;border-radius:999px;border:1px solid #e5e7eb;background:#f7f7f7;font-weight:700;font-size:.85rem;color:#374151}
        .msg{margin-top:10px;background:#fbfbfb;border:1px solid var(--line);border-radius:14px;padding:16px;color:#111;line-height:1.7;white-space:pre-wrap;word-break:break-word}
        .meta{display:flex;gap:10px;flex-wrap:wrap;margin-top:8px}
        .meta .tag{background:#f6f7f9;border:1px solid var(--line);border-radius:999px;padding:.3rem .7rem;color:#374151;font-weight:700;font-size:.85rem}

        .footer-rail{background:#0f0d0d;border-top:1px solid #2b2525;padding:14px 20px;display:flex;gap:10px;justify-content:flex-end}
        .muted{color:#6b7280}
        a.mail,a.tel{color:#2563eb;text-decoration:none} a.mail:hover,a.tel:hover{color:#1e40af}
    </style>
</head>
<body>
<div class="page">

    <div class="crumbs">
        <?= $this->Html->link('Admin', ['prefix'=>'Admin','controller'=>'Admin','action'=>'index']) ?>
        &nbsp;/&nbsp;
        <?= $this->Html->link('Inquiries', ['action'=>'index']) ?>
        &nbsp;/&nbsp;
        <span>View</span>
    </div>

    <div class="card">
        <div class="card-head">
            <div class="title">
                <span class="badge"><i class="fa-solid fa-envelope"></i> Inquiry</span>
                <h1><?= h($inquiry->user_name ?? 'Guest') ?></h1>
            </div>
            <div class="head-actions">
                <?= $this->Html->link('<i class="fa-solid fa-list"></i>&nbsp; All Inquiries',
                    ['action' => 'index'],
                    ['escape' => false, 'class' => 'btn']
                ) ?>
                <?= $this->Form->postLink('<i class="fa-solid fa-trash"></i>&nbsp; Delete',
                    ['action' => 'delete', $inquiry->id],
                    ['escape' => false, 'class' => 'btn btn--danger',
                     'confirm' => __('Delete this inquiry from {0}?', $inquiry->user_name ?: $inquiry->email)]
                ) ?>
            </div>
        </div>

        <div class="panel">
            <div class="grid">

                <!-- LEFT: Message -->
                <div>
                    <div class="kv">
                        <strong>From</strong>
                        <div>
                            <?= h($inquiry->user_name ?? '—') ?><br>
                            <?php if (!empty($inquiry->email)): ?>
                                <a class="mail" href="mailto:<?= h($inquiry->email) ?>">
                                    <?= h($inquiry->email) ?>
                                </a>
                            <?php else: ?>
                                <span class="muted">No email</span>
                            <?php endif; ?>
                            <?php if (!empty($inquiry->phonenumber)): ?>
                                <div><a class="tel" href="tel:<?= h($inquiry->phonenumber) ?>"><?= h($inquiry->phonenumber) ?></a></div>
                            <?php endif; ?>
                        </div>
                    </div>

                    <div class="kv">
                        <strong>Type</strong>
                        <div>
                            <span class="pill"><?= h($inquiry->inquiry_type ?? 'general') ?></span>
                        </div>
                    </div>

                    <div class="kv">
                        <strong>Submitted</strong>
                        <div>
                            <?php
                                $dt = $inquiry->inquiry_time ?? $inquiry->created ?? null;
                                echo $dt ? $dt->format('M d, Y · h:i A') : '—';
                            ?>
                        </div>
                    </div>

                    <div class="kv">
                        <strong>Status</strong>
                        <div>
                            <?= !empty($inquiry->complete) ? '<span class="tag">Resolved</span>' : '<span class="tag">Open</span>' ?>
                        </div>
                    </div>

                    <div class="kv" style="border-bottom:none;">
                        <strong>Message</strong>
                        <div class="msg"><?= h($inquiry->message ?? '—') ?></div>
                    </div>
                </div>

                <!-- RIGHT: Extra / meta -->
                <div>
                    <div class="kv">
                        <strong>Inquiry ID</strong>
                        <div class="mono">#<?= (int)$inquiry->id ?></div>
                    </div>

                    <?php if (isset($inquiry->user_id)): ?>
                        <div class="kv">
                            <strong>User ID</strong>
                            <div class="mono"><?= (int)$inquiry->user_id ?></div>
                        </div>
                    <?php endif; ?>

                    <div class="kv" style="border-bottom:none;">
                        <strong>Actions</strong>
                        <div class="meta">
                            <?= $this->Html->link('<i class="fa-solid fa-arrow-left"></i>&nbsp; Back',
                                ['action' => 'index'],
                                ['escape' => false, 'class' => 'btn']
                            ) ?>
                            <?= $this->Form->postLink('<i class="fa-solid fa-trash"></i>&nbsp; Delete',
                                ['action' => 'delete', $inquiry->id],
                                ['escape' => false, 'class' => 'btn btn--danger',
                                 'confirm' => __('Are you sure you want to delete this inquiry?')]
                            ) ?>
                        </div>
                    </div>
                </div>

            </div>
        </div>

        <div class="footer-rail">
            <?= $this->Html->link('<i class="fa-solid fa-list-ul"></i>&nbsp; Back to list',
                ['action' => 'index'],
                ['escape' => false, 'class' => 'btn']
            ) ?>
        </div>
    </div>
</div>
</body>
</html>
