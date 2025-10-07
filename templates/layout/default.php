<!DOCTYPE html>
<html>
<head>
    <?= $this->Html->charset() ?>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>
        <?= $cakeDescription ?>: <?= $this->fetch('title') ?>
    </title>
    <?= $this->Html->meta('icon') ?>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <?= $this->Html->css(['normalize.min', 'milligram.min', 'fonts', 'cake', 'homepagestyle', 'dropdown']) ?>
    
    <?= $this->fetch('meta') ?>
    <?= $this->fetch('css') ?>
    <?= $this->fetch('script') ?>
</head>
<body>

    <div class="site-wrapper">
        <header class="site-header">
            <div class="nav">
                <a class="logo" href="../homepage/">
                    <?= $this->Html->image('saltynsnacklogo.png', [
                        'alt' => 'SnackShop Logo',
                        'width' => '50',
                        'height' => '50'
                    ]) ?>
                    <span class="tag">Snack & Bold</span>
                </a>

                <div class="cs-ul-wrapper">
                    <ul id="cs-expanded" class="cs-ul" aria-expanded="false">
                        <li class="cs-li"><?= $this->Html->link('FIND OUT MORE', ['controller' => 'FindOutMore', 'action' => 'index', 'prefix' => false], ['class' => 'cs-li-link']) ?></li>
                        <!-- <li class="cs-li dropdown"> -->
                            <!-- <a href="#" class="cs-li-link dropdown-toggle" data-bs-toggle="dropdown">PRODUCTS</a>
                            <ul class="dropdown-menu cs-dropdown">
                                <li><?= $this->Html->link('Sweet', ['controller' => 'Products', 'action' => 'sweet'], ['class' => 'cs-dropdown-item']) ?></li>
                                <li><?= $this->Html->link('Salty', ['controller' => 'Products', 'action' => 'salty'], ['class' => 'cs-dropdown-item']) ?></li>
                                <li><?= $this->Html->link('New Arrivals', ['controller' => 'Products', 'action' => 'newarrivals'], ['class' => 'cs-dropdown-item']) ?></li>
                            </ul> -->
                        <!-- </li> -->
                        <li class="cs-li">
                            <?= $this->Html->link('PRODUCTS', ['controller' => 'Products', 'action' => 'index', 'prefix' => false], ['class' => 'cs-li-link']) ?>
                        </li>
                        <li class="cs-li">
                            <?= $this->Html->link('CONTACT US', ['controller' => 'InquiryPage', 'action' => 'index', 'prefix' => false], ['class' => 'cs-li-link']) ?>
                        </li>
                    </ul>
                </div>

                <button class="login-button">
                    <a href="../admin/login/" class="cs-li-link">
                        LOGIN
                    </a>
                </button>

                <form>
                    <div class="search">
                        <span class="search-icon material-symbols-outlined"></span>
                        <input class="search-input" type="search" placeholder="Search for any product">
                    </div>
                </form>
            </div>
        </header>

        <main class="main container">
            <?= $this->Flash->render() ?>
            <?= $this->fetch('content') ?>
        </main>

        <footer class="site-footer">
            <div class="footer-container">
                <p>© <?= date('Y') ?> Snack & Bold. All rights reserved.</p>

                <nav class="footer-nav">
                    <?= $this->Html->link('Privacy Policy', '#') ?>
                    <?= $this->Html->link('Terms of Service', '#') ?>
                    <?= $this->Html->link('Contact', ['controller' => 'Pages', 'action' => 'display', 'inquirypage']) ?>
                </nav>

                <div class="footer-social">
                    <a href="#" aria-label="Facebook"><i class="fab fa-facebook"></i></a>
                    <a href="#" aria-label="Instagram"><i class="fab fa-instagram"></i></a>
                    <a href="#" aria-label="Twitter"><i class="fab fa-x-twitter"></i></a>
                </div>
            </div>
        </footer>

    </div> 

</body>
</html>

<style>
    html, body {
        height: 100%;     
        margin: 0;      
    }

    .site-wrapper {
        display: flex;
        flex-direction: column;
        min-height: 100vh; 
    }

    .main {
        flex: 1;           
    }

    .site-footer {
        background: #222;  
        color: #fff;
        padding: 20px;
        text-align: center;
    }
</style>