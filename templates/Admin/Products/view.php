<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Product $product
 */
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <?= $this->Html->charset() ?>
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title><?= h($product->product_name) ?> • Admin</title>

    <!-- Your existing bundles (safe to keep) -->
    <?= $this->Html->css(['normalize.min', 'milligram.min', 'fonts', 'cake']) ?>

    <!-- Icons (optional) -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <style>
    :root {
        --bg-1:#141212;
        --bg-2:#3d3535;
        --card:#1b1717cc; 
        --text:#f5f5f5;       /* brighter main text */
        --muted:#d0ccc7;      /* lighter muted text */
        --gold:#eab308;
        --gold-2:#a16207;
        --line:#2b2525;
        --success:#22c55e;
        --danger:#ef4444;
        --shadow: 0 10px 30px rgba(0,0,0,.35);
        --radius: 18px;
    }

    html,body{
        min-height:100%;
        background:
            radial-gradient(120% 160% at 20% 0%, #a49e9e 0%, #423a3a 60%, #141212 100%);
        color:var(--text);
        font-family: ui-sans-serif, system-ui, -apple-system, Segoe UI, Roboto, "Helvetica Neue", Arial, "Apple Color Emoji","Segoe UI Emoji";
    }

    .page{
        max-width: 1250px;
        margin: 48px auto 72px;
        padding: 0 20px;
    }

    .admin-bar{
        display:flex;align-items:center;justify-content:space-between;
        margin-bottom: 22px;
    }
    .admin-bar .breadcrumb{
        font-size:.95rem;color:var(--muted);
    }
    .admin-bar .breadcrumb a{ color:var(--muted); text-decoration:none; }
    .admin-bar .breadcrumb a:hover{ color:var(--text); }

    .card{
        background:var(--card);
        border:1px solid var(--line);
        border-radius:var(--radius);
        box-shadow: var(--shadow);
        overflow:hidden;
    }

    .product-header{
        display:flex;align-items:center;justify-content:space-between;
        padding:22px 26px;border-bottom:1px solid var(--line);
        background:linear-gradient(180deg, rgba(234,179,8,.08), transparent);
    }
    .title{
        display:flex;align-items:center;gap:14px;
    }
    .title h1{
        margin:0;font-size:1.8rem;font-weight:700;letter-spacing:.3px;
        color:var(--text);
    }
    .badge{
        display:inline-flex;align-items:center;gap:6px;
        padding:6px 10px;border-radius:999px;
        background:rgba(234,179,8,.1);color:var(--gold);
        border:1px solid rgba(234,179,8,.25);font-size:.9rem;font-weight:600;
    }

    .actions{
        display:flex;gap:10px;flex-wrap:wrap;
    }
    .btn{
        --p:12px;--r:12px;
        display:inline-flex;align-items:center;gap:8px;
        padding:8px var(--p);border-radius:var(--r);
        text-decoration:none;border:1px solid var(--line);
        color:black(--text);background:rgba(255,255,255,.04);
        transition:.18s ease; backdrop-filter: blur(6px);
        font-weight:600;
    }
    .btn:hover{ transform:translateY(-1px); border-color:#4a4040; }
    .btn--gold{ background: linear-gradient(180deg, var(--gold), var(--gold-2));
                border-color:transparent; color:#1b160c; font-weight:700; }
    .btn--ghost{ background:transparent; }
    .btn--danger{ color:#fff; background: linear-gradient(180deg, #ef4444, #b91c1c); border-color:transparent; }

    .content{
        display:grid;grid-template-columns: 360px 1fr;gap:26px;padding:26px;
        background:#fff; 
        color:#111; /* dark text for readability */
    }
    @media (max-width: 980px){ .content{ grid-template-columns: 1fr; } }

    .image-box{
        background:#0f0d0d;border:1px solid var(--line);border-radius:14px;
        display:flex;align-items:center;justify-content:center;
        aspect-ratio:1/1; overflow:hidden;
    }
    .image-box img{ width:100%; height:100%; object-fit:cover; }

    .details{
        display:grid;gap:18px;
        color:#111; /* ensure visible text */
        font-size:1rem;
    }
    .kv{
        display:grid;grid-template-columns: 180px 1fr;gap:8px;
    }
    .kv strong{ color:#222; font-weight:700; }
    .kv div{ color:#000; font-weight:600; }

    .price{
        display:inline-flex; align-items:baseline; gap:8px;
        font-weight:800; font-size:1.6rem; letter-spacing:.3px;
        color:#8a6b00;
    }
    .price small{
        color:#444; font-weight:600; font-size:.9rem;
    }
    .divider{ height:1px;background:#ccc;margin:6px 0 2px; }

    .desc{
        padding:0 26px 26px;
        background:var(--card);
        border-top:1px solid var(--line);
    }
    .desc h3{
        margin:0 0 10px; font-size:1.2rem; color:var(--text);
        letter-spacing:.3px; font-weight:700;
    }
    .desc p{ margin:0; line-height:1.7; color:var(--text); font-size:1rem; }

    /* side rail */
    .rail{
        margin-top:18px; display:flex; gap:10px; flex-wrap:wrap;
    }
    .rail .btn{ font-size:.95rem; }
    </style>


</head>

<body>
<div class="page">

    <div class="admin-bar">
        <div class="breadcrumb">
            <?= $this->Html->link('Admin', ['prefix' => 'Admin', 'controller' => 'Admin', 'action' => 'index']) ?>
            &nbsp;/&nbsp;
            <?= $this->Html->link('Products', ['action' => 'index']) ?>
            &nbsp;/&nbsp;
            <span><?= h($product->product_name) ?></span>
        </div>

        <div class="rail">
            <?= $this->Html->link('<i class="fa-solid fa-list"></i>&nbsp; All Products', ['action' => 'index'], ['escape' => false, 'class' => 'btn btn--ghost']) ?>
            <?= $this->Html->link('<i class="fa-solid fa-plus"></i>&nbsp; New Product', ['action' => 'add'], ['escape' => false, 'class' => 'btn btn--gold']) ?>
        </div>
    </div>

    <div class="card">

        <!-- Header with quick actions -->
        <div class="product-header">
            <div class="title">
                <span class="badge"><i class="fa-solid fa-box"></i> Product</span>
                <h1><?= h($product->product_name) ?></h1>
            </div>

            <div class="actions">
                <?= $this->Html->link('<i class="fa-solid fa-pen"></i> Edit',
                    ['action' => 'edit', $product->product_id],
                    ['escape' => false, 'class' => 'btn']
                ) ?>

                <?= $this->Form->postLink('<i class="fa-solid fa-trash"></i> Delete',
                    ['action' => 'delete', $product->product_id],
                    [
                        'escape' => false,
                        'class' => 'btn btn--danger',
                        'confirm' => __('Are you sure you want to delete # {0}?', $product->product_id)
                    ]
                ) ?>
            </div>
        </div>

        <!-- Main content -->
        <div class="content">
            <div class="image-box">
                <?= $this->Html->image(
                    $product->image_url ?: 'placeholder.png',
                    ['alt' => $product->product_name, 'loading' => 'lazy']
                ) ?>
            </div>

            <div class="details">
                <div class="kv">
                    <strong>Category</strong>
                    <div>
                        <?php if ($product->hasValue('category')): ?>
                            <?= $this->Html->link(
                                $product->category->category_name,
                                ['controller' => 'Categories', 'action' => 'view', $product->category->category_id]
                            ) ?>
                        <?php else: ?>
                            —
                        <?php endif; ?>
                    </div>
                </div>

                <div class="kv">
                    <strong>Product ID</strong>
                    <div><?= $this->Number->format($product->product_id) ?></div>
                </div>

                <div class="kv">
                    <strong>Price</strong>
                    <div class="price">
                        $<?= $this->Number->format($product->price) ?>
                        <small>incl. GST</small>
                    </div>
                </div>

                <div class="kv">
                    <strong>Sales</strong>
                    <div>
                        <?= $product->sales === null ? '0' : $this->Number->format($product->sales) ?>
                    </div>
                </div>

                <div class="kv">
                    <strong>Created</strong>
                    <div><?= h($product->created_at) ?></div>
                </div>

                <div class="divider"></div>

                <div class="rail">
                    <?= $this->Html->link('<i class="fa-solid fa-list-ul"></i>&nbsp; Back to list',
                        ['action' => 'index'],
                        ['escape' => false, 'class' => 'btn']
                    ) ?>
                    <?= $this->Html->link('<i class="fa-solid fa-plus"></i>&nbsp; New product',
                        ['action' => 'add'],
                        ['escape' => false, 'class' => 'btn btn--gold']
                    ) ?>
                </div>
            </div>
        </div>

        <div class="desc">
            <h3>Description</h3>
            <p><?= $this->Text->autoParagraph(h($product->description ?: '—')); ?></p>
        </div>

    </div>
</div>
</body>
</html>
