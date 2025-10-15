<?php
/**
 * @var \App\View\AppView $this
 * @var iterable<\App\Model\Entity\Product> $products
 * @var \Cake\Collection\CollectionInterface|\App\Model\Entity\Category[] $categories
 */

// Extract unique categories from products for the dropdown
$uniqueCategories = [];
foreach ($products as $product) {
    if (!empty($product->category->category_name)) {
        $uniqueCategories[$product->category->category_name] = $product->category->category_name;
    }
}
?>

<head>
    <?= $this->Html->charset() ?>
    <?= $this->Html->css(['normalize.min', 'milligram.min', 'fonts', 'cake', 'home', 'homepagestyle', 'productlist', 'cart']) ?>
    <?= $this->Html->script('script') ?>
    <title>Salty & Bold</title>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        .filter-bar {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 1rem;
            margin: 1.5rem 0;
            padding: 1.5rem 2rem; /* bigger padding */
            background: #f9fafb;
            border-radius: 1rem;
            box-shadow: 0 2px 6px rgba(0,0,0,0.1);
            font-size: 1.1rem; /* bigger text */
        }

        .filter-group label {
            font-weight: 600;
            font-size: 1rem; /* bigger label text */
            color: #555;
        }

        .filter-group input,
        .filter-group select {
            border-radius: 8px;
            padding: 0.6rem 0.8rem; /* bigger input/select */
            border: 1px solid #ccc;
            background: white;
            font-size: 1rem;
            transition: 0.2s;
        }

        .filter-group select {
            cursor: pointer;
        }

        .filter-group select:hover, 
        .filter-group input:hover {
            border-color: #888;
        }
        .filter-actions button {
            background-color: #333;
            color: white;
            border: none;
            padding: 0.6rem 1rem;
            border-radius: 8px;
            cursor: pointer;
            transition: 0.2s;
            font-weight: 500;
        }
        .filter-actions button:hover {
            background-color: #555;
        }
        .filter-actions button#resetFilter {
            background: #aaa;
        }
        .product-card {
            transition: transform 0.2s, box-shadow 0.2s;
        }
        .product-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 6px 12px rgba(0,0,0,0.1);
        }
        .product-info h4 {
            margin-bottom: 0.3rem;
        }
    </style>
</head>

<div class="products-index-content">
    <h3>Products</h3>

    <div class="filter-bar">
        <div class="filter-group">
            <label for="search">Search</label>
            <input type="text" id="search" placeholder="Search products...">
        </div>

        <div class="filter-group">
            <label for="category">Category</label>
            <select id="category">
                <option value="">All Categories</option>
                <?php foreach ($uniqueCategories as $catName): ?>
                    <option value="<?= strtolower(h($catName)) ?>">
                        <?= h($catName) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="filter-group">
            <label for="priceRange">Max Price ($)</label>
            <input type="number" id="priceRange" placeholder="e.g. 100">
        </div>

        <div class="filter-actions">
            <a id="applyFilter"></a>
            <button id="resetFilter"><i class="fa fa-rotate-left"></i> Reset</button>
        </div>
    </div>

    <!-- Product Cards -->
    <div class="card-container" id="productList">
        <?php foreach ($products as $product): ?>
            <div class="product-card"
                data-url="<?= $this->Url->build(['controller' => 'Products', 'action' => 'view', $product->product_id]) ?>"
                data-category="<?= strtolower(h($product->category->category_name ?? '')) ?>"
                data-name="<?= strtolower(h($product->product_name)) ?>"
                data-price="<?= h($product->price) ?>">

                <div class="product-image">
                    <?= $this->Html->image(
                        $product->image_url,
                        ['alt' => $product->product_name, 'width' => '200', 'height' => '200']
                    ) ?>
                </div>

                <div class="product-info">
                    <h4><?= h($product->product_name) ?></h4>
                    <p><strong>Category:</strong> <?= h($product->category->category_name ?? '—') ?></p>
                    <p><strong>Price:</strong> $<?= $this->Number->format($product->price) ?></p>
                </div>

                <div class="product-actions">
                    <?= $this->Form->create(null, [
                        'url' => ['controller' => 'Products', 'action' => 'addToCart', $product->product_id],
                        'type' => 'post'
                    ]) ?>
                        <input type="number" name="quantity" value="1" min="1" class="quantity-input">
                        <?= $this->Form->button('Add To Cart', ['class' => 'btn-add-to-cart']) ?>
                    <?= $this->Form->end() ?>
                </div>
            </div>
        <?php endforeach; ?>
    </div>

    <!-- Pagination -->
    <div class="paginator">
        <ul class="pagination">
            <?= $this->Paginator->first('<< ' . __('first')) ?>
            <?= $this->Paginator->prev('< ' . __('previous')) ?>
            <?= $this->Paginator->numbers() ?>
            <?= $this->Paginator->next(__('next') . ' >') ?>
            <?= $this->Paginator->last(__('last') . ' >>') ?>
        </ul>
        <p><?= $this->Paginator->counter(__('Page {{page}} of {{pages}}, showing {{current}} record(s) out of {{count}} total')) ?></p>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', () => {
        const cards = Array.from(document.querySelectorAll('.product-card'));
        const searchInput = document.getElementById('search');
        const categorySelect = document.getElementById('category');
        const priceInput = document.getElementById('priceRange');
        const applyBtn = document.getElementById('applyFilter');
        const resetBtn = document.getElementById('resetFilter');

        function applyFilters() {
            const keyword = searchInput.value.trim().toLowerCase();
            const category = categorySelect.value.trim().toLowerCase();
            const maxPrice = parseFloat(priceInput.value) || Infinity;

            cards.forEach(card => {
                const name = card.dataset.name.toLowerCase();
                const cat = card.dataset.category.toLowerCase();
                const price = parseFloat(card.dataset.price);

                const isVisible =
                    (!keyword || name.includes(keyword)) &&
                    (!category || cat === category) &&
                    price <= maxPrice;

                card.style.display = isVisible ? 'flex' : 'none';
            });
        }

        function resetFilters() {
            searchInput.value = '';
            categorySelect.value = '';
            priceInput.value = '';
            applyFilters();
        }

        applyBtn.addEventListener('click', applyFilters);
        resetBtn.addEventListener('click', resetFilters);
        searchInput.addEventListener('input', applyFilters);
        searchInput.addEventListener('keypress', e => {
            if (e.key === 'Enter') applyFilters();
        });
        categorySelect.addEventListener('change', applyFilters);
        priceInput.addEventListener('input', applyFilters);

        cards.forEach(card => {
            card.addEventListener('click', e => {
                if (e.target.closest('a') || e.target.closest('button') || e.target.closest('input')) return;
                const url = card.dataset.url;
                if (url) window.location.href = url;
            });
        });
        
        const MAX_QUANTITY = 100; 
        // Quantity input enforcement ---
        document.querySelectorAll('.quantity-input').forEach(input => {
            input.addEventListener('input', () => {
                let value = parseInt(input.value) || 1;
                if (value > MAX_QUANTITY) {
                    input.value = MAX_QUANTITY;
                }
                if (value < 1) input.value = 1; // enforce minimum
            });
        });
    });
</script>
