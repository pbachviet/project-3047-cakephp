<!--<!DOCTYPE html>-->
<!--<html lang="en">-->
<!--    <head>-->
<!--        --><?php //= $this->Html->charset() ?>
<!--        <title>Salty & Bold</title>-->
<!--        --><?php //= $this->Html->css(['normalize.min', 'milligram.min', 'fonts', 'cake', 'home', 'homepagestyle']) ?>
<!--        --><?php //= $this->Html->script('script') ?>
<!---->
<!--        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">-->
<!--        <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200&icon_names=search" />-->
<!--        <link rel="stylesheet" href="webroot/css/homepagestyle.css">-->
<!--    </head>-->
<!---->
<!--    <body>-->
<!--        <header>-->
<!--            <div class="nav">-->
<!--                <a class="logo" href="">-->
<!--                    --><?php //= $this->Html->image('saltynsnacklogo.png', ['alt' => 'SnackShop Logo', 'width' => '50', 'height' => '50']) ?>
<!--                    <span class="tag">Snack & Bold</span>-->
<!--                </a>-->
<!---->
<!--                <div class="cs-ul-wrapper">-->
<!--                    <ul id="cs-expanded" class="cs-ul" aria-expanded="false">-->
<!--                        <li class="cs-li">-->
<!--                            <a href="" class="cs-li-link">-->
<!--                                FIND OUT MORE-->
<!--                            </a>-->
<!--                        </li>-->
<!--                        <li class="cs-li">-->
<!--                            <a href="" class="cs-li-link">-->
<!--                                PRODUCTS-->
<!--                            </a>-->
<!--                        </li>-->
<!--                        <li class="cs-li">-->
<!--                            <!-- <a href="../InquiryPage/index.php" class="cs-li-link"> -->-->
<!--                            <a href="../inquirypage/" class="cs-li-link">-->
<!--                                CONTACT US-->
<!--                            </a>-->
<!--                        </li>-->
<!--                    </ul>-->
<!--                </div>-->
<!---->
<!--                <button class="login-button">Login</button>-->
<!---->
<!--                <form>-->
<!--                    <div class="search">-->
<!--                        <span class="search-icon material-symbols-outlined">search</span>-->
<!--                        <input class="search-input" type="search" placeholder="Search for any product">-->
<!--                    </div>-->
<!--                </form>-->
<!---->
<!--            </div>-->
<!--        </header>-->
<!---->
<!--        <section class="hero">-->
<!--            <h1>Your favourite snacks, delivered fast</h1>-->
<!--            <p>Browse the menu, add to cart, and checkout — all in your browser.</p>-->
<!--            <button>Shop Now!</button>-->
<!--        </section>-->
<!---->
<!---->
<!--        <div class="seasonal-header">-->
<!--            <span class="category">NEW PRODUCTS</span>-->
<!--        </div>-->
<!---->
<!--        <div class="slideshow-container">-->
<!---->
<!--            <div class="snack-slide fade">-->
<!--                <div class="numbertext">1 / 3</div>-->
<!--                --><?php //= $this->Html->image('cookie.png', ['alt' => 'Snack 1']) ?>
<!--            </div>-->
<!---->
<!--            <div class="snack-slide fade">-->
<!--                <div class="numbertext">2 / 3</div>-->
<!--                --><?php //= $this->Html->image('m chocolate.png', ['alt' => 'Snack 2']) ?>
<!--            </div>-->
<!---->
<!--            <div class="snack-slide fade">-->
<!--                <div class="numbertext">3 / 3</div>-->
<!--                --><?php //= $this->Html->image('macarons.png', ['alt' => 'Snack 3']) ?>
<!--            </div>-->
<!---->
<!---->
<!--        </div>-->
<!---->
<!--        <div style="text-align:center">-->
<!--            <span class="dot"></span>-->
<!--            <span class="dot"></span>-->
<!--            <span class="dot"></span>-->
<!--        </div>-->
<!---->
<!--        <script>-->
<!--            let slideIndex = 0;-->
<!--            showSlides();-->
<!---->
<!--            function showSlides() {-->
<!--                let i;-->
<!--                let slides = document.getElementsByClassName("snack-slide");-->
<!--                let dots = document.getElementsByClassName("dot");-->
<!--                for (i = 0; i < slides.length; i++) {-->
<!--                    slides[i].style.display = "none";-->
<!--                }-->
<!--                slideIndex++;-->
<!--                if (slideIndex > slides.length) {slideIndex = 1}-->
<!--                for (i = 0; i < dots.length; i++) {-->
<!--                    dots[i].className = dots[i].className.replace(" active", "");-->
<!--                }-->
<!--                slides[slideIndex-1].style.display = "block";-->
<!--                dots[slideIndex-1].className += " active";-->
<!--                setTimeout(showSlides, 2000); // Change image every 2 seconds-->
<!--            }-->
<!---->
<!--        </script>-->
<!---->
<!--        <hr class="hr">-->
<!---->
<!--        <div class="best-seller">-->
<!--            <span class="category">BEST SELLERS</span>-->
<!--        </div>-->
<!---->
<!--        <section class="product-list">-->
<!--            <div class="product">-->
<!--                --><?php //= $this->Html->image('chip.png', ['alt' => 'Potato Chips']) ?>
<!--                <h3>Potato Chips</h3>-->
<!--                <p>$3.50</p>-->
<!--                <button>Add to Cart</button>-->
<!--            </div>-->
<!--            <div class="product">-->
<!--                --><?php //= $this->Html->image('chocolate.png', ['alt' => 'Chocolate Bar']) ?>
<!--                <h3>Chocolate Bar</h3>-->
<!--                <p>$2.00</p>-->
<!--                <button>Add to Cart</button>-->
<!--            </div>-->
<!--            <div class="product">-->
<!--                --><?php //= $this->Html->image('popcorn.png', ['alt' => 'Popcorn']) ?>
<!--                <h3>Popcorn</h3>-->
<!--                <p>$1.50</p>-->
<!--                <button>Add to Cart</button>-->
<!--            </div>-->
<!--        </section>-->
<!---->
<!--        <hr class="hr">-->
<!---->
<!--        <section class="shop-by-category">-->
<!--            <span class="category">SHOP BY CATEGORY</span>-->
<!---->
<!--            <div class="">-->
<!---->
<!--            </div>-->
<!---->
<!--        </section>-->
<!---->
<!--        <footer class="footer">-->
<!--            <div class="footer-container">-->
<!--                <p>© 2025 Snack & Bold. All rights reserved.</p>-->
<!---->
<!--                 <nav class="footer-nav">-->
<!--                    <a href="">Privacy Policy</a>-->
<!--                    <a href="">Terms of Service</a>-->
<!--                    <a href="../InquiryPage/index.php">Contact</a>-->
<!--                </nav>-->
<!---->
<!--                <div class="footer-social">-->
<!--                    <a href="#" aria-label="Facebook"><i class="fab fa-facebook"></i></a>-->
<!--                    <a href="#" aria-label="Instagram"><i class="fab fa-instagram"></i></a>-->
<!--                    <a href="#" aria-label="Twitter"><i class="fab fa-x-twitter"></i></a>-->
<!--                </div>-->
<!--            </div>-->
<!--        </footer>-->
<!--    </body>-->
<!--</html>-->



<!DOCTYPE html>
<html lang="en">

<head>
    <?= $this->Html->charset() ?>
    <title>Salty & Bold</title>
    <?= $this->Html->css(['normalize.min', 'milligram.min', 'fonts', 'cake', 'home', 'homepagestyle']) ?>
    <?= $this->Html->script('script') ?>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200&icon_names=search" />
    <link rel="stylesheet" href="webroot/css/homepagestyle.css">
</head>

<body>
<header>
    <div class="nav">
        <a class="logo" href="">
            <?= $this->Html->image('saltynsnacklogo.png', ['alt' => 'SnackShop Logo', 'width' => '50', 'height' => '50']) ?>
            <span class="tag">Snack & Bold</span>
        </a>

        <div class="cs-ul-wrapper">
            <ul id="cs-expanded" class="cs-ul" aria-expanded="false">
                <li class="cs-li">
                    <a href="" class="cs-li-link">
                        FIND OUT MORE
                    </a>
                </li>
                <li class="cs-li">
                    <a href="" class="cs-li-link">
                        PRODUCTS
                    </a>
                </li>
                <li class="cs-li">
                    <!-- <a href="../InquiryPage/index.php" class="cs-li-link"> -->
                    <a href="../inquirypage/" class="cs-li-link">
                        CONTACT US
                    </a>
                </li>
            </ul>
        </div>

        <button class="login-button">Login</button>

        <form>
            <div class="search">
                <span class="search-icon material-symbols-outlined">search</span>
                <input class="search-input" type="search" placeholder="Search for any product">
            </div>
        </form>

    </div>
</header>

<section class="hero">
    <h1>Your favourite snacks, delivered fast</h1>
    <p>Browse the menu, add to cart, and checkout — all in your browser.</p>
    <button>Shop Now!</button>
</section>


<div class="seasonal-header">
    <span class="category">NEW PRODUCTS</span>
</div>

<div class="slideshow-container">
    <?php foreach ($newProducts as $key => $product): ?>
        <div class="snack-slide fade">
            <div class="numbertext"><?= $key ?> / 3</div>
            <?= $this->Html->image($product->image_url, ['alt' => $product->product_name, 'width' => '300px', 'height' => '300px']) ?>
            <!-- <div class="text"><?= $product->product_name ?></div> -->
        </div>

    <?php endforeach; ?>

    <!-- <div class="snack-slide fade">
            <div class="numbertext">1 / 3</div>
            <?= $this->Html->image('cookie.png', ['alt' => 'Snack 1']) ?>
        </div>

        <div class="snack-slide fade">
            <div class="numbertext">2 / 3</div>
            <?= $this->Html->image('m chocolate.png', ['alt' => 'Snack 2']) ?>
        </div>

        <div class="snack-slide fade">
            <div class="numbertext">3 / 3</div>
            <?= $this->Html->image('macarons.png', ['alt' => 'Snack 3']) ?>
        </div> -->


</div>

<div style="text-align:center">
    <span class="dot"></span>
    <span class="dot"></span>
    <span class="dot"></span>
</div>

<script>
    let slideIndex = 0;
    showSlides();

    function showSlides() {
        let i;
        let slides = document.getElementsByClassName("snack-slide");
        let dots = document.getElementsByClassName("dot");
        for (i = 0; i < slides.length; i++) {
            slides[i].style.display = "none";
        }
        slideIndex++;
        if (slideIndex > slides.length) {
            slideIndex = 1
        }
        for (i = 0; i < dots.length; i++) {
            dots[i].className = dots[i].className.replace(" active", "");
        }
        slides[slideIndex - 1].style.display = "block";
        dots[slideIndex - 1].className += " active";
        setTimeout(showSlides, 2000); // Change image every 2 seconds
    }
</script>

<hr class="hr">

<div class="best-seller">
    <span class="category">BEST SELLERS</span>
</div>

<section class="product-list">

    <?php foreach ($bestProducts as $key => $product): ?>
        <div class="product">
            <?= $this->Html->image($product->image_url, ['alt' => $product->product_name]) ?>
            <h3>
                <?php echo $product->product_name ?>
            </h3>
            <p>$<?= $product->price ?></p>
            <button>Add to Cart</button>
        </div>

    <?php endforeach; ?>

</section>

<hr class="hr">

<section class="shop-by-category">
    <span class="category">SHOP BY CATEGORY</span>

    <div class="">

    </div>

</section>

<footer class="footer">
    <div class="footer-container">
        <p>© 2025 Snack & Bold. All rights reserved.</p>

        <nav class="footer-nav">
            <a href="">Privacy Policy</a>
            <a href="">Terms of Service</a>
            <a href="../InquiryPage/index.php">Contact</a>
        </nav>

        <div class="footer-social">
            <a href="#" aria-label="Facebook"><i class="fab fa-facebook"></i></a>
            <a href="#" aria-label="Instagram"><i class="fab fa-instagram"></i></a>
            <a href="#" aria-label="Twitter"><i class="fab fa-x-twitter"></i></a>
        </div>
    </div>
</footer>
</body>

</html>
