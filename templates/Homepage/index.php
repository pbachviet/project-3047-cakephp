<!DOCTYPE html>
<html>
<head>
    <?= $this->Html->charset() ?>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= $cakeDescription ?>: <?= $this->fetch('title') ?></title>
    <?= $this->Html->meta('icon') ?>
    <?= $this->Html->css(['normalize.min', 'milligram.min', 'fonts', 'cake']) ?>
    <?= $this->fetch('meta') ?>
    <?= $this->fetch('css') ?>
    <?= $this->fetch('script') ?>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        html, body {
            width: 100%;
            overflow-x: hidden;
        }

        :root {
            --primary-color: #8B4513;
            --secondary-color: #D4AF37;
            --accent-color: #C19A6B;
            --light-color: #F8F4E9;
            --dark-color: #2C2C2C;
            --text-color: #333333;
            --white: #FFFFFF;
            --shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
            --transition: all 0.3s ease;
        }

        body {
            font-family: 'Lato', sans-serif;
            color: var(--text-color);
            background-color: var(--light-color);
            line-height: 1.7;
        }

        .site-wrapper {
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        main.main.container {
            flex: 1;
            width: 100%;
            max-width: 100%;
            padding: 0 !important;
            margin: 0 !important;
        }

        /* HERO SECTION */
        .hero {
            background: linear-gradient(rgba(44, 44, 44, 0.6), rgba(44, 44, 44, 0.6)), 
                        url('/img/background.jpg') center/cover no-repeat;
            width: 100%;
            height: 60vh;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            text-align: center;
            color: var(--white);
            padding: 0 20px;
        }

        .hero h1 {
            font-size: 3.5rem;
            font-weight: 700;
            margin-bottom: 1.5rem;
            text-shadow: 2px 2px 6px rgba(0, 0, 0, 0.4);
        }

        .hero p {
            font-size: 1.5rem;
            max-width: 700px;
            margin-bottom: 2.5rem;
        }

        .hero button {
            background-color: var(--secondary-color);
            color: var(--dark-color);
            border: none;
            padding: 14px 36px;
            font-size: 1.1rem;
            font-weight: 600;
            border-radius: 30px;
            cursor: pointer;
            transition: var(--transition);
            box-shadow: var(--shadow);
        }

        .hero button:hover {
            background-color: var(--primary-color);
            color: var(--white);
            transform: translateY(-3px);
            box-shadow: 0 6px 15px rgba(0, 0, 0, 0.15);
        }

        /* SECTION HEADER */
        .section-header {
            text-align: center;
            margin: 5rem 0 2rem;
        }

        .section-header .category {
            font-size: 2.2rem;
            font-weight: 700;
            color: var(--primary-color);
            position: relative;
            display: inline-block;
            padding-bottom: 10px;
        }

        .section-header .category::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 50%;
            transform: translateX(-50%);
            width: 80px;
            height: 3px;
            background-color: var(--secondary-color);
        }

        /* ABOUT SECTION */
        .about-section {
            display: flex;
            flex-wrap: wrap;
            max-width: 1200px;
            margin: 0 auto 5rem;
            padding: 0 20px;
            align-items: center;
        }

        .about-text {
            flex: 1;
            min-width: 300px;
            padding: 20px 40px;
        }

        .about-text h2 {
            font-size: 2.8rem;
            color: var(--primary-color);
            margin-bottom: 1.5rem;
        }

        .about-text p {
            font-size: 1.4rem;
            margin-bottom: 1.5rem;
            color: var(--text-color);
        }

        .about-images {
            flex: 1;
            min-width: 300px;
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            grid-gap: 15px;
            padding: 20px;
        }

        .about-images img {
            width: 100%;
            height: 200px;
            object-fit: cover;
            border-radius: 8px;
            box-shadow: var(--shadow);
            transition: var(--transition);
        }

        .about-images img:hover {
            transform: scale(1.03);
        }

        .about-images img:nth-child(1) {
            grid-column: 1 / 3;
            height: 250px;
        }

        .divider {
            width: 80%;
            height: 1px;
            background: linear-gradient(to right, transparent, var(--accent-color), transparent);
            margin: 4rem auto;
        }

        /* PRODUCT GRID */
        .product-list {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 40px;
            max-width: 1200px;
            margin: 0 auto 6rem;
            padding: 0 30px;
        }

        /* PRODUCT CARD */
        .product {
            background: var(--white);
            border-radius: 16px;
            overflow: hidden;
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.08);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            display: flex;
            flex-direction: column;
            height: 380px;
            position: relative;
        }

        .product:hover {
            transform: translateY(-6px);
            box-shadow: 0 12px 30px rgba(0, 0, 0, 0.12);
        }

        /* BADGE */
        .product-badge {
            position: absolute;
            top: 12px;
            right: 12px;
            background: var(--secondary-color);
            color: var(--dark-color);
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 0.75rem;
            font-weight: 700;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
            z-index: 2;
        }

        /* PRODUCT IMAGE */
        .product-image {
            position: relative;
            flex: 1.3;
            overflow: hidden;
            background: var(--light-color);
        }

        .product-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.5s ease;
        }

        .product:hover .product-image img {
            transform: scale(1.08);
        }

        /* PRODUCT INFO */
        .product-info {
            flex: 1;
            padding: 1.2rem 1rem 1.6rem;
            text-align: center;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }

        .product-info h3 {
            font-size: 1.25rem;
            font-weight: 700;
            color: var(--primary-color);
            margin-bottom: 0.4rem;
        }

        .rating {
            display: flex;
            justify-content: center;
            margin-bottom: 0.4rem;
            gap: 3px;
        }

        .rating i {
            color: #FFC107;
            font-size: 0.9rem;
        }

        .price {
            font-size: 1.3rem;
            font-weight: 700;
            color: var(--secondary-color);
            margin: 0.8rem 0;
        }

        /* BUTTON */
        .add-cart-btn {
            background: linear-gradient(135deg, var(--primary-color), var(--accent-color));
            color: var(--white);
            border: none;
            padding: 10px 20px;
            border-radius: 30px;
            font-size: 0.95rem;
            font-weight: 600;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            box-shadow: var(--shadow);
            transition: all 0.3s ease;
        }

        .add-cart-btn:hover {
            background: var(--secondary-color);
            color: var(--dark-color);
            transform: translateY(-2px);
        }

        .add-cart-btn:hover:before {
            left: 100%;
        }

        .product-overlay {
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
            background: linear-gradient(to top, rgba(0,0,0,0.7), transparent);
            padding: 30px 20px 20px;
            color: white;
            transform: translateY(10px);
            opacity: 0;
            transition: all 0.3s ease;
        }

        .product:hover .product-overlay {
            opacity: 1;
            transform: translateY(0);
        }

        .quick-view-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            background: linear-gradient(135deg, var(--primary-color), var(--accent-color));
            color: var(--white);
            border: none;
            border-radius: 30px;
            padding: 10px 20px;
            font-size: 0.9rem;
            font-weight: 600;
            text-decoration: none;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .quick-view-btn:hover {
            background: var(--white);
            transform: scale(1.05);
        }

        @media (max-width: 768px) {
            .hero h1 { font-size: 2.4rem; }
            .hero p { font-size: 1.1rem; }
            .about-section { flex-direction: column; }
            .about-text p { font-size: 1.2rem; }
            .product-list { grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); }
            .product-image { height: 200px; }
        }
    </style>
</head>

<body>
    <main class="main container">
        <?= $this->Flash->render() ?>
        <div class="site-wrapper">

            <!-- HERO -->
            <section class="hero">
                <h1><?= $this->ContentBlock->text('home-hero-title') ?: 'Your favourite snacks, delivered fast' ?></h1>
                <p><?= $this->ContentBlock->html('home-hero-subtitle') ?: 'Browse the menu, add to cart, and checkout — all in your browser.' ?></p>
                <a href="../products/">
                    <button class="add-cart-btn"><?= $this->ContentBlock->text('home-hero-button') ?: 'Shop Now!' ?></button>
                </a>  
            </section>

            <!-- ABOUT -->
            <div class="section-header">
                <span class="category"><?= $this->ContentBlock->text('about-section-title') ?: 'OUR STORY' ?></span>
            </div>

            <section class="about-section">
                <div class="about-text">
                    <h2><?= $this->ContentBlock->text('about-heading') ?: 'Welcome to Salty & Bold' ?></h2>
                    <p><?= $this->ContentBlock->html('about-paragraph-1') ?: 'At Salty & Bold, we believe that snacking should be an experience...' ?></p>
                    <p><?= $this->ContentBlock->html('about-paragraph-2') ?: 'We work directly with artisan producers...' ?></p>
                    <p><?= $this->ContentBlock->html('about-paragraph-3') ?: 'Our commitment extends beyond great snacks...' ?></p>
                </div>
                <div class="about-images">
                    <?= $this->ContentBlock->image('about-image-1') ?: $this->Html->image('about-us-homepage-1.jpg', ['alt' => 'About image 1']) ?>
                    <?= $this->ContentBlock->image('about-image-2') ?: $this->Html->image('about-us-homepage-2.jpg', ['alt' => 'About image 2']) ?>
                    <?= $this->ContentBlock->image('about-image-3') ?: $this->Html->image('about-us-homepage-3.jpg', ['alt' => 'About image 3']) ?>
                </div>
            </section>

            <div class="divider"></div>

            <!-- BEST SELLERS -->
            <div class="section-header">
                <span class="category">BEST SELLERS</span>
            </div>

            <section class="product-list">
                <?php foreach ($bestProducts as $product): ?>
                    <div class="product">
                        <div class="product-badge">BEST SELLER</div>
                        <div class="product-image">
                            <?= $this->Html->image($product->image_url, ['alt' => $product->product_name]) ?>
                            <div class="product-overlay">
                                <a href="<?= $this->Url->build(['controller' => 'Products', 'action' => 'view', $product->product_id]) ?>" class="quick-view-btn">
                                    <i class="fas fa-eye"></i> Quick View
                                </a>
                            </div>
                        </div>
                        <div class="product-info">
                            <h3><?= h($product->product_name) ?></h3>
                            <div class="rating">
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star-half-alt"></i>
                            </div>
                            <p class="price">$<?= number_format($product->price, 2) ?></p>
                                <div class="product-actions">
                                    <a href="../products/">
                                    <?= $this->Form->create(null, [
                                        'url' => ['controller' => 'Products', 'action' => 'addToCart', $product->product_id],
                                        'type' => 'post'
                                    ]) ?>
                                        <?= $this->Form->button('Add To Cart', ['class' => 'add-cart-btn']) ?>
                                    <?= $this->Form->end() ?>
                                    </a>
                                </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </section>

        </div>
    </main>
</body>
</html>