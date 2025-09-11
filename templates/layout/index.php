<!DOCTYPE html>
<html lang="en">
<head>
    <?= $this->Html->charset() ?>
    <title>Salty & Bold</title>
    <?= $this->Html->css(['normalize.min', 'milligram.min', 'fonts', 'cake', 'home', 'homepagestyle']) ?>
    <?= $this->Html->css(['homepagestyle', 'dropdown']) ?>
    <?= $this->Html->script('script') ?>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200&icon_names=search" /> 
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    
    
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
                    <a href="../homepage/" class="cs-li-link">
                        HOMEPAGE
                    </a>
                </li>

                
                <li class="cs-li dropdown">
                    <a href="../products/" class="cs-li-link dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false">
                        PRODUCTS
                    </a>
                    <ul class="dropdown-menu cs-dropdown">
                        <li><a class="cs-dropdown-item" href="../products/sweet">Sweet</a></li>
                        <li><a class="cs-dropdown-item" href="../products/salty">Salty</a></li>
                        <li><a class="cs-dropdown-item" href="../products/newarrivals">New Arrivals</a></li>
                        <li><a class="cs-dropdown-item" href="../products/">All Products</a></li>
                    </ul>
                </li>

                <li class="cs-li">
                    <a href="../inquirypage/" class="cs-li-link">
                        CONTACT US
                    </a>
                </li>

                <li class="cs-li">
                    <a href="../inquirypage/" class="cs-li-link">
                        ORDER OPTIONS
                    </a>
                </li>
            </ul>
        </div>
    
        <a href="../login/">
            <button class="login-button">Login</button>
        </a>

        <form>
            <div class="search">
                <span class="search-icon material-symbols-outlined">search</span>
                <input class="search-input" type="search" placeholder="Search for any product">
            </div>
        </form>

    </div>
</header>


<?= $this->Flash->render() ?>
<?= $this->fetch('content') ?>

<footer class="footer">
    <div class="footer-container">
        <p>© 2025 Snack & Bold. All rights reserved.</p>

        <nav class="footer-nav">
            <a href="">Privacy Policy</a>
            <a href="">Terms of Service</a>
            <a href="../inquirypage/">Contact</a>
        </nav>

        <div class="footer-social">
            <a href="#" aria-label="Facebook"><i class="fab fa-facebook"></i></a>
            <a href="#" aria-label="Instagram"><i class="fab fa-instagram"></i></a>
            <a href="#" aria-label="Twitter"><i class="fab fa-x-twitter"></i></a>
        </div>
    </div>
</footer>


<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

