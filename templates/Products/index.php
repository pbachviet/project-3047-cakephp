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

        /* New styles for price range filter */
        .price-filter-wrapper {
            position: relative;
        }

        .price-display {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            padding: 0.6rem 0.8rem;
            background: white;
            border: 1px solid #ccc;
            border-radius: 8px;
            cursor: pointer;
            font-size: 1rem;
            transition: 0.2s;
            min-width: 200px;
            justify-content: space-between;
            box-sizing: border-box;
        }

        .price-display:hover {
            border-color: #888;
        }

        .price-display i {
            font-size: 0.8rem;
            color: #666;
            transition: transform 0.2s;
        }

        .price-display.open i {
            transform: rotate(180deg);
        }

        .price-dropdown {
            position: absolute;
            top: 100%;
            left: 0;
            margin-top: 0.5rem;
            background: white;
            border: 1px solid #ddd;
            border-radius: 8px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.15);
            padding: 1rem;
            z-index: 100;
            display: none;
            min-width: 280px;
        }

        .price-dropdown.show {
            display: block;
        }

        .price-range-buttons {
            display: flex;
            flex-wrap: wrap;
            gap: 0.5rem;
            margin-bottom: 0.8rem;
        }

        .price-range-btn {
            padding: 0.6rem 0.8rem;
            border: 1px solid #ddd;
            background: white;
            border-radius: 8px;
            cursor: pointer;
            font-size: 1rem;
            transition: all 0.2s;
            font-weight: 500;
            color: #000;
        }

        .price-range-btn:hover {
            border-color: #333;
            background: #f5f5f5;
            color: #000;
        }

        .price-range-btn.active {
            background: #333;
            color: white;
            border-color: #333;
        }

        .price-divider {
            margin: 0.8rem 0;
            border: none;
            border-top: 1px solid #eee;
        }

        .custom-price-inputs {
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .custom-price-inputs input {
            width: 80px;
            padding: 0.6rem 0.8rem;
            font-size: 1rem;
            border: 1px solid #ddd;
            border-radius: 8px;
            box-sizing: border-box;
        }

        .custom-price-inputs span {
            color: #666;
        }


        /*Cart Icon */
        .products-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 1.5rem;
        }

        .products-header h3 {
            margin: 0;
        }

        .cart-icon-button {
            display: flex;
            align-items: center;
            gap: 0.3rem;
            text-decoration: none;
            color: #007bff;
            font-weight: 500;
        }


        .filter-bar {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 1rem;
            margin: 1.5rem 0;
            padding: 1.5rem 2rem;
            background: #f9fafb;
            border-radius: 1rem;
            box-shadow: 0 2px 6px rgba(0,0,0,0.1);
            font-size: 1.1rem;
            opacity: 1;
            transition: opacity 0.3s ease, margin 0.3s ease, padding 0.3s ease;

        }

        .filter-bar.hidden {
            opacity: 0;
            margin: 0;
            padding: 0;
            max-height: 0;
            pointer-events: none;
        }

        .price-dropdown {
            position: absolute;
            top: 100%;
            left: 0;
            margin-top: 0.5rem;
            background: #fff;
            border: 1px solid #ddd;
            border-radius: 8px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.15);
            padding: 1rem;
            z-index: 1000;
            display: none;
            min-width: 280px;
        }


    </style>
</head>

<div class="products-index-content">
    <div class="products-header">
        <h3>Products</h3>

        <!-- Cart Icon -->
        <a href="<?= $this->Url->build(['controller' => 'Cart', 'action' => 'index']) ?>"
           class="cart-icon-button" id="cart-toggle">
            <span>CART</span>
            <i class="fa fa-shopping-cart"></i>
            <span class="cart-count"><?= count($this->request->getSession()->read('Cart') ?? []) ?></span>
        </a>
    </div>


    <button id="filterToggle" type="button">
        <i class="fa fa-filter"></i>
        <span id="filterToggleText">Hide Filters</span>
    </button>

    <div class="filter-bar" id="filterBar">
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

        <!--        <div class="filter-group">-->
        <!--            <label for="priceRange">Max Price ($)</label>-->
        <!--            <input type="number" id="priceRange" placeholder="e.g. 100">-->
        <!--        </div>-->

        <div class="filter-group">
            <label>Price Range ($)</label>
            <div class="price-filter-wrapper">
                <div class="price-display" id="priceDisplay">
                    <span id="priceDisplayText">All Prices</span>
                    <i class="fa fa-chevron-down"></i>
                </div>
                <div class="price-dropdown" id="priceDropdown">
                    <div class="price-range-buttons">
                        <button type="button" class="price-range-btn" data-min="0" data-max="20">$0-20</button>
                        <button type="button" class="price-range-btn" data-min="20" data-max="40">$20-40</button>
                        <button type="button" class="price-range-btn" data-min="40" data-max="60">$40-60</button>
                        <button type="button" class="price-range-btn" data-min="60" data-max="80">$60-80</button>

                    </div>
                    <hr class="price-divider">
                    <div class="custom-price-inputs">
                        <label for="priceRange" style="font-size: 0.9rem; color: #666;">Max Price ($)</label>
                        <input type="number" id="priceRange" placeholder="e.g. 100" min="0" style="width: 100%;">
                    </div>
                </div>
            </div>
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
        const priceDisplay = document.getElementById('priceDisplay');
        const priceDropdown = document.getElementById('priceDropdown');
        const priceDisplayText = document.getElementById('priceDisplayText');
        const priceRangeButtons = document.querySelectorAll('.price-range-btn');
        const priceInput = document.getElementById('priceRange');
        const resetBtn = document.getElementById('resetFilter');

        let selectedMinPrice = 0;
        let selectedMaxPrice = null;

        priceDisplay.addEventListener('click', (e) => {
            e.stopPropagation();
            priceDropdown.classList.toggle('show');
            priceDisplay.classList.toggle('open');
        });
        document.addEventListener('click', (e) => {
            if (!priceDisplay.contains(e.target) && !priceDropdown.contains(e.target)) {
                priceDropdown.classList.remove('show');
                priceDisplay.classList.remove('open');
            }
        });

        function updatePriceDisplay() {
            if (priceInput.value) {
                priceDisplayText.textContent = `$${priceInput.value}`;
            } else if (selectedMinPrice || selectedMaxPrice) {
                const maxText = selectedMaxPrice !== null ? `$${selectedMaxPrice}` : '...';
                priceDisplayText.textContent = `$${selectedMinPrice} - ${maxText}`;
            } else {
                priceDisplayText.textContent = 'All Prices';
            }
        }

        priceRangeButtons.forEach(btn => {
            btn.addEventListener('click', () => {
                priceRangeButtons.forEach(b => b.classList.remove('active'));
                btn.classList.add('active');
                selectedMinPrice = parseFloat(btn.dataset.min);
                selectedMaxPrice = parseFloat(btn.dataset.max);
                priceInput.value = '';
                updatePriceDisplay();
                applyFilters();
                setTimeout(() => {
                    priceDropdown.classList.remove('show');
                    priceDisplay.classList.remove('open');
                }, 100);
            });
        });

        priceInput.addEventListener('input', () => {
            priceRangeButtons.forEach(b => b.classList.remove('active'));
            applyFilters();
        });

        function applyFilters() {
            const keyword = searchInput.value.trim().toLowerCase();
            const category = categorySelect.value.trim().toLowerCase();
            const maxPrice = priceInput.value ? parseFloat(priceInput.value) : selectedMaxPrice;

            let anyVisible = false;

            cards.forEach(card => {
                const name = card.dataset.name.toLowerCase();
                const cat = card.dataset.category.toLowerCase();
                const price = parseFloat(card.dataset.price);

                const isVisible =
                    (!keyword || name.includes(keyword)) &&
                    (!category || cat === category) &&
                    price >= selectedMinPrice &&
                    (maxPrice === null || price <= maxPrice);

                card.style.display = isVisible ? 'flex' : 'none';
                if (isVisible) anyVisible = true;
            });

            let noProductsDiv = document.getElementById('noProductsMessage');
            if (!noProductsDiv) {
                noProductsDiv = document.createElement('div');
                noProductsDiv.id = 'noProductsMessage';
                // No matching products found.
                noProductsDiv.textContent = 'No matching products found.';
                noProductsDiv.style.margin = '1rem';
                noProductsDiv.style.fontSize = '1.1rem';
                noProductsDiv.style.color = '#555';
                noProductsDiv.style.fontWeight = '800';
                document.getElementById('productList').appendChild(noProductsDiv);
            }
            noProductsDiv.style.display = anyVisible ? 'none' : 'block';
        }

        searchInput.addEventListener('input', applyFilters);
        categorySelect.addEventListener('change', applyFilters);

        resetBtn.addEventListener('click', () => {
            searchInput.value = '';
            categorySelect.value = '';
            priceInput.value = '';
            selectedMinPrice = 0;
            selectedMaxPrice = null;
            priceRangeButtons.forEach(b => b.classList.remove('active'));
            updatePriceDisplay();
            applyFilters();
        });

        cards.forEach(card => {
            card.addEventListener('click', e => {
                if (e.target.closest('a') || e.target.closest('button') || e.target.closest('input')) return;
                const url = card.dataset.url;
                if (url) window.location.href = url;
            });
        });


        const filterToggle = document.getElementById('filterToggle');
        const filterBar = document.getElementById('filterBar');
        const filterToggleText = document.getElementById('filterToggleText');

        filterToggle.addEventListener('click', () => {
            filterBar.classList.toggle('hidden');
            filterToggle.classList.toggle('active');


            if (filterBar.classList.contains('hidden')) {
                filterToggleText.textContent = 'Show Filters';
            } else {
                filterToggleText.textContent = 'Hide Filters';
            }
        });
    });



</script>
