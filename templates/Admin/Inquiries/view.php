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
            --line:#ece9e6;
            --gold:#eab308;
            --gold-2:#a16207;
            --danger:#ef4444;
            --shadow:0 10px 30px rgba(0,0,0,.35);
            --radius:18px;
            --primary:#2563eb;
            --primary-2:#1d4ed8;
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
        .btn--primary{background:linear-gradient(180deg,var(--primary),var(--primary-2));border-color:transparent}
        .btn--danger{background:linear-gradient(180deg,#ef4444,#b91c1c);border-color:transparent}
        .btn-eq{min-width:120px;height:40px;justify-content:center}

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
        .tag{border-radius:999px;padding:.3rem .7rem;color:#374151;font-weight:700;font-size:1.55rem}
        .status-ok{background:#d1fae5;color:#065f46}
        .status-bad{background:#fee2e2;color:#991b1b}

        .footer-rail{background:#0f0d0d;border-top:1px solid #2b2525;padding:14px 20px;display:flex;gap:10px;justify-content:flex-end}
        a.mail,a.tel{color:#2563eb;text-decoration:none} a.mail:hover,a.tel:hover{color:#1e40af}

        /* Modal (custom) */
        .modal-backdrop{position:fixed;inset:0;background:rgba(0,0,0,.55);backdrop-filter:blur(2px);display:none;align-items:center;justify-content:center;z-index:1000;}
        .modal-backdrop.is-open{display:flex;}
        .modal{width:min(820px, 96vw); background:#fff; color:#0f1115; border-radius:16px;box-shadow:0 24px 60px rgba(0,0,0,.45); overflow:hidden;transform:translateY(8px); opacity:0; transition:.18s ease;}
        .modal-backdrop.is-open .modal{transform:translateY(0); opacity:1;}
        .modal-head{display:flex;align-items:center;justify-content:space-between;padding:16px 20px;border-bottom:1px solid #eef0f3;background:linear-gradient(180deg,#f8fafc,#fff)}
        .modal-head h3{margin:0;font-size:1.1rem;font-weight:800}
        .xbtn{border:none;background:transparent;font-size:1.25rem;cursor:pointer;color:#6b7280}
        .xbtn:hover{color:#111}
        .modal-body{padding:22px 20px}
        .modal-footer{padding:14px 20px;border-top:1px solid #eef0f3;display:flex;gap:12px;justify-content:flex-end;background:#fafafa}

        .input, textarea{width:100%;border:1px solid #d1d5db;border-radius:12px;padding:12px 14px;font-size:16px;line-height:1.5;color:#0f1115;background:#fff}
        .input[readonly]{background:#f8fafc;color:#374151}
        textarea{min-height:180px;resize:vertical}
        label.muted{display:block;margin-bottom:6px;color:#374151;font-weight:700}
        .hint{font-size:.92rem;color:#6b7280;margin-top:6px}
        .input:focus, textarea:focus{outline:none;border-color:#6366f1; box-shadow:0 0 0 3px rgba(99,102,241,.18)}
        .btn-surface{background:#f3f4f6;color:#111;border:1px solid #e5e7eb;padding:10px 16px;border-radius:12px;font-weight:700}
        .btn-surface:hover{background:#e5e7eb}
        .btn-strong{padding:10px 16px;border-radius:12px;font-weight:800}

        /* --- FIXES --- */
        /* Logo text color */
        .site-header .tag { color:#d4af37; font-weight:700; }
        .site-header .logo { color:inherit; text-decoration:none; }
        .site-header .logo:hover .tag { color:#fde68a; }

        /* Modal footer buttons alignment */
        .modal-footer .btn-surface,
        .modal-footer .btn.btn-strong {
            display:inline-flex;
            align-items:center;
            height:40px;
            padding:10px 16px;
            border-radius:12px;
            line-height:1;
        }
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
            </div>
        </div>

        <div class="panel">
            <div class="grid">
                <!-- LEFT -->
                <div>
                    <div class="kv">
                        <strong>From</strong>
                        <div>
                            <?= h($inquiry->user_name ?? '—') ?><br>
                            <?php if (!empty($inquiry->email)): ?>
                                <a class="mail" href="mailto:<?= h($inquiry->email) ?>"><?= h($inquiry->email) ?></a>
                            <?php endif; ?>
                            <?php if (!empty($inquiry->phonenumber)): ?>
                                <div><a class="tel" href="tel:<?= h($inquiry->phonenumber) ?>"><?= h($inquiry->phonenumber) ?></a></div>
                            <?php endif; ?>
                        </div>
                    </div>

                    <div class="kv">
                        <strong>Type</strong>
                        <div><span class="pill"><?= h($inquiry->inquiry_type ?? 'general') ?></span></div>
                    </div>

                    <div class="kv">
                        <strong>Submitted</strong>
                        <div><?php $dt = $inquiry->inquiry_time ?? $inquiry->created ?? null; echo $dt ? $dt->format('M d, Y · h:i A') : '—'; ?></div>
                    </div>

                    <div class="kv">
                        <strong>Status</strong>
                        <div>
                            <?php if (!empty($inquiry->replied) && $inquiry->replied == 1): ?>
                                <span class="tag" style="background:#d1fae5; color:#065f46; border:1px solid #10b981;">Replied</span>
                            <?php else: ?>
                                <span class="tag" style="background:#fee2e2; color:#991b1b; border:1px solid #ef4444;">Not Replied</span>
                            <?php endif; ?>
                        </div>
                    </div>

                    <div class="kv" style="border-bottom:none;">
                        <strong>Message</strong>
                        <div class="msg"><?= h($inquiry->message ?? '—') ?></div>
                    </div>
                </div>

                <!-- RIGHT -->
                <div>
                    <div class="kv">
                        <strong>Inquiry ID</strong>
                        <div class="mono">#<?= (int)$inquiry->id ?></div>
                    </div>

                    <div class="kv" style="border-bottom:none;">
                        <strong>Actions</strong>
                        <div class="meta">
                            <?php if (!empty($inquiry->email)): ?>
                            <button type="button" class="btn btn--primary btn-eq" data-modal-open="#replyModal">
                                <i class="fa-solid fa-reply"></i>&nbsp; Reply
                            </button>
                            <?php endif; ?>
                            <?= $this->Form->postLink('<i class="fa-solid fa-trash"></i>&nbsp; Delete',
                                ['action' => 'delete', $inquiry->id],
                                ['escape' => false, 'class' => 'btn btn--danger btn-eq',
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

<!-- Reply Modal -->
<?php if (!empty($inquiry->email)): ?>
<div id="replyModal" class="modal-backdrop" aria-hidden="true" role="dialog" aria-modal="true">
  <div class="modal" role="document">
    <div class="modal-head">
      <h3><i class="fa-solid fa-reply"></i> Reply to <?= h($inquiry->user_name ?: $inquiry->email) ?></h3>
      <button class="xbtn" type="button" aria-label="Close reply dialog" data-modal-close>&times;</button>
    </div>

    <?= $this->Form->create(null, ['url' => ['action' => 'reply', $inquiry->id], 'escape' => false]) ?>
      <div class="modal-body">
        <div class="mb-2">
          <label class="muted">To</label>
          <input class="input" type="email" value="<?= h($inquiry->email) ?>" readonly>
          <input type="hidden" name="to" value="<?= h($inquiry->email) ?>">
        </div>
        <div class="mb-2">
          <label class="muted">Subject</label>
          <input class="input" name="subject" type="text"
                 value="<?= h('Re: Inquiry #' . $inquiry->id . ' • ' . ($inquiry->user_name ?? 'Customer')) ?>" required>
        </div>
        <div class="mb-1">
          <label class="muted">Message</label>
          <?php $dt = $inquiry->inquiry_time ?? $inquiry->created ?? null; ?>
          <textarea name="message" required placeholder="Write your reply..."><?= h("\n—\nOn " . ($dt?->format('M d, Y h:i A') ?? '') . ", {$inquiry->user_name}:\n" . (string)$inquiry->message) ?></textarea>
          <div class="hint">Your reply will be emailed to the sender.</div>
        </div>
      </div>

      <div class="modal-footer">
        <button type="button" class="btn-surface" data-modal-close>Cancel</button>
        <button type="submit" class="btn btn--primary btn-strong"><i class="fa-solid fa-paper-plane"></i> Send reply</button>
      </div>
    <?= $this->Form->end() ?>
  </div>
</div>
<?php endif; ?>

<script>
(function(){
  const openers = document.querySelectorAll('[data-modal-open]');
  function openModal(id){
    const el = document.querySelector(id);
    if(!el) return;
    el.classList.add('is-open');
    el.setAttribute('aria-hidden', 'false');
    const first = el.querySelector('input[name="subject"]') || el.querySelector('textarea');
    if(first) setTimeout(() => first.focus(), 40);
  }
  function closeModal(el){
    if(!el) return;
    el.classList.remove('is-open');
    el.setAttribute('aria-hidden', 'true');
  }
  openers.forEach(btn => btn.addEventListener('click', e => {
    e.preventDefault(); openModal(btn.getAttribute('data-modal-open'));
  }));
  document.addEventListener('click', e => {
    if(e.target.closest('[data-modal-close]')) closeModal(e.target.closest('.modal-backdrop'));
    if(e.target.classList.contains('modal-backdrop')) closeModal(e.target);
  });
  document.addEventListener('keydown', e => {
    if(e.key === 'Escape'){ const o=document.querySelector('.modal-backdrop.is-open'); if(o) closeModal(o); }
  });
})();
</script>
</body>
</html>
