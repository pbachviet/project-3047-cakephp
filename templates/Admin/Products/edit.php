<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Product $product
 * @var string[]|\Cake\Collection\CollectionInterface $categories
 */
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <?= $this->Html->charset() ?>
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Edit • <?= h($product->product_name ?? 'Product') ?></title>

    <?= $this->Html->css(['normalize.min', 'milligram.min', 'fonts', 'cake']) ?>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css"/>

    <style>
        :root{
            --bg-1:#141212;
            --bg-2:#3d3535;
            --card:#1b1717cc;
            --panel:#ffffff;          /* white panel for perfect contrast */
            --text:#f5f5f5;           /* bright text on dark bg */
            --dark:#111;              /* dark text on white */
            --muted:#6b6b6b;          /* helper text */
            --line:#e7e4e0;
            --gold:#eab308;
            --gold-2:#a16207;
            --danger:#ef4444;
            --shadow: 0 10px 30px rgba(0,0,0,.35);
            --radius: 18px;
        }

        html,body{
            min-height:100%;
            background: radial-gradient(120% 160% at 20% 0%, #a49e9e 0%, #423a3a 60%, #141212 100%);
            font-family: ui-sans-serif, system-ui, -apple-system, Segoe UI, Roboto, "Helvetica Neue", Arial;
            color: var(--text);
        }

        .page{
            max-width: 1100px;
            margin: 48px auto 72px;
            padding: 0 20px;
        }

        .crumbs{
            color:#d8d6d2;
            margin-bottom: 18px;
            font-size: .95rem;
        }
        .crumbs a{ color:#d8d6d2; text-decoration:none; }
        .crumbs a:hover{ color:#fff; }

        .card{
            background: var(--card);
            border: 1px solid #2b2525;
            border-radius: var(--radius);
            box-shadow: var(--shadow);
            overflow: hidden;
        }

        .card-head{
            display:flex; align-items:center; justify-content:space-between;
            padding:20px 24px;
            border-bottom: 1px solid rgba(255,255,255,.06);
            background: linear-gradient(180deg, rgba(234,179,8,.08), transparent);
        }
        .card-head h1{
            margin:0; font-size:1.6rem; letter-spacing:.3px; font-weight:800; color:#fff;
        }
        .head-actions{ display:flex; gap:10px; flex-wrap:wrap; }

        .btn{
            --r:12px; --p:12px;
            display:inline-flex; align-items:center; gap:8px;
            padding:8px var(--p);
            border-radius: var(--r);
            text-decoration:none; cursor:pointer;
            border:1px solid rgba(255,255,255,.12);
            color:#777070; background:rgba(255,255,255,.06);
            transition:.18s ease; backdrop-filter: blur(6px);
            font-weight:700;
        }
        .btn:hover{ transform: translateY(-1px); }
        .btn--gold{ background: linear-gradient(180deg, var(--gold), var(--gold-2)); border-color:transparent; color:#1b160c; }
        .btn--danger{ background: linear-gradient(180deg, #ef4444, #b91c1c); border-color:transparent; color:#fff; }
        .btn--ghost{ background: transparent; }

        /* content panel (white) for absolute readability of form fields */
        .panel{
            background: var(--panel);
            color: var(--dark);
            padding: 26px;
        }

        .grid{
            display:grid; gap:26px;
            grid-template-columns: 1fr 360px;
        }
        @media (max-width: 980px){
            .grid{ grid-template-columns: 1fr; }
        }

        /* Cake form overrides inside white panel */
        .form .input,
        .form .select,
        .form .textarea{
            margin-bottom:16px;
        }
        .form label{
            color: #222 !important;    /* strong label */
            font-weight: 700;
            margin-bottom: 6px;
            display:block;
        }
        .form input[type="text"],
        .form input[type="number"],
        .form input[type="file"],
        .form select,
        .form textarea{
            width:100%;
            border:1px solid var(--line);
            border-radius:12px;
            background:#fff;
            color:#111;                /* dark text */
            padding:12px 14px;
            font-size:1rem;
            outline:none;
            transition:border-color .15s ease, box-shadow .15s ease;
        }
        .form input:focus,
        .form select:focus,
        .form textarea:focus{
            border-color:#d2a106;
            box-shadow:0 0 0 3px rgba(234,179,8,.25);
        }
        .form .help{
            color: var(--muted);
            font-size: .9rem;
            margin-top: 6px;
        }

        .panel-footer{
            display:flex; gap:10px; align-items:center; justify-content:flex-end;
            border-top:1px solid var(--line);
            padding-top:18px; margin-top:18px;
        }

        /* image preview box */
        .preview{
            background:#0f0d0d;
            border:1px solid #2b2525;
            border-radius:14px;
            min-height: 260px;
            display:flex; align-items:center; justify-content:center;
            overflow:hidden;
        }
        .preview img{
            width:100%; height:100%; object-fit:cover;
        }

        /* Aside “Actions” on dark footer strip for consistency */
        .footer-rail{
            background: #0f0d0d;
            border-top: 1px solid #2b2525;
            padding: 14px 20px;
            display:flex; gap:10px; flex-wrap:wrap; justify-content:flex-end;
        }
    </style>
</head>

<body>
<div class="page">
    <div class="crumbs">
        <?= $this->Html->link('Admin', ['prefix' => 'Admin', 'controller' => 'Admin', 'action' => 'index']) ?>
        &nbsp;/&nbsp;
        <?= $this->Html->link('Products', ['action' => 'index']) ?>
        &nbsp;/&nbsp;
        <span>Edit</span>
    </div>

    <div class="card">
        <div class="card-head">
            <h1><i class="fa-solid fa-pen-to-square"></i>&nbsp; Edit Product</h1>
            <div class="head-actions">
                <?= $this->Html->link('<i class="fa-solid fa-list"></i>&nbsp; All Products', ['action' => 'index'], ['escape'=>false,'class'=>'btn btn--ghost']) ?>
                <?= $this->Form->postLink('<i class="fa-solid fa-trash"></i>&nbsp; Delete',
                    ['action' => 'delete', $product->product_id],
                    ['escape'=>false,'class'=>'btn btn--danger',
                     'confirm' => __('Are you sure you want to delete # {0}?', $product->product_id)])
                ?>
            </div>
        </div>

        <div class="panel">
            <?= $this->Form->create($product, ['enctype' => 'multipart/form-data', 'class' => 'form']) ?>

            <div class="grid">
                <div>
                    <?php
                        echo $this->Form->control('category_id', [
                            'options' => $categories,
                            'label' => 'Category'
                        ]);
                        echo $this->Form->control('product_name', [
                            'label' => 'Product Name',
                            'placeholder' => 'e.g., French Baguette'
                        ]);
                        echo $this->Form->control('description', [
                            'rows' => 4,
                            'label' => 'Description',
                            'placeholder' => 'Short description...',
                        ]);
                        echo $this->Form->control('price', [
                            'type' => 'number', 'step' => '0.01', 'min' => 0.01,
                            'label' => 'Price ($)'
                        ]);
                        echo $this->Form->control('sales', [
                            'type' => 'number', 'min' => 0,
                            'label' => 'Sales'
                        ]);
                        echo $this->Form->control('product_picture', [
                            'type' => 'file',
                            'label' => 'Product Picture',
                            'accept' => 'image/*',
                            'required' => false,
                            'data-preview' => '#imgPreview'
                        ]);
                    ?>
                    <div class="panel-footer">
                        <?= $this->Html->link('<i class="fa-solid fa-rotate-left"></i>&nbsp; Cancel',
                            ['action' => 'index'],
                            ['escape'=>false,'class'=>'btn']) ?>
                        <?= $this->Form->button('<i class="fa-solid fa-floppy-disk"></i>&nbsp; Save', ['escapeTitle'=>false, 'class'=>'btn btn--gold']) ?>
                    </div>
                </div>

                <div>
                    <div class="preview" id="imgPreview">
                        <?php if (!empty($product->image_url)): ?>
                            <?= $this->Html->image($product->image_url, ['alt' => $product->product_name]) ?>
                        <?php else: ?>
                            <span style="color:#8d8d8d">Image preview</span>
                        <?php endif; ?>
                    </div>
                    <p class="help" style="margin-top:10px;">Choose a JPG/PNG under ~3MB. Preview updates instantly.</p>
                </div>
            </div>

            <?= $this->Form->end() ?>
        </div>

        <div class="footer-rail">
            <?= $this->Html->link('<i class="fa-solid fa-plus"></i>&nbsp; New Product', ['action' => 'add'], ['escape'=>false,'class'=>'btn btn--gold']) ?>
            <?= $this->Html->link('<i class="fa-solid fa-list-ul"></i>&nbsp; Back to list', ['action' => 'index'], ['escape'=>false,'class'=>'btn']) ?>
        </div>
    </div>
</div>

<script>
// instant preview for file input (uses data-preview="#imgPreview")
document.addEventListener('change', (e) => {
    const input = e.target;
    if (input.type === 'file' && input.files && input.files[0]) {
        const targetSel = input.getAttribute('data-preview');
        const box = targetSel ? document.querySelector(targetSel) : null;
        if (!box) return;

        const reader = new FileReader();
        reader.onload = ev => {
            box.innerHTML = '';
            const img = new Image();
            img.src = ev.target.result;
            img.style.width = '100%';
            img.style.height = '100%';
            img.style.objectFit = 'cover';
            box.appendChild(img);
        };
        reader.readAsDataURL(input.files[0]);
    }
});
</script>
</body>
</html>
