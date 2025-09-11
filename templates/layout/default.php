<?php
/**
 * CakePHP(tm) : Rapid Development Framework (https://cakephp.org)
 * Copyright (c) Cake Software Foundation, Inc. (https://cakefoundation.org)
 *
 * Licensed under The MIT License
 * For full copyright and license information, please see the LICENSE.txt
 * Redistributions of files must retain the above copyright notice.
 *
 * @copyright     Copyright (c) Cake Software Foundation, Inc. (https://cakefoundation.org)
 * @link          https://cakephp.org CakePHP(tm) Project
 * @since         0.10.0
 * @license       https://opensource.org/licenses/mit-license.php MIT License
 * @var \App\View\AppView $this
 */

$cakeDescription = 'CakePHP: the rapid development php framework';
?>
<!DOCTYPE html>
<html>
<head>
    <?= $this->Html->charset() ?>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>
        <?= $cakeDescription ?>:
        <?= $this->fetch('title') ?>
    </title>
    <?= $this->Html->meta('icon') ?>


    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

    <?= $this->Html->css(['normalize.min', 'milligram.min', 'fonts', 'cake', 'homepagestyle']) ?>
    <?= $this->Html->css(['homepagestyle', 'dropdown']) ?>
    
    <?= $this->fetch('meta') ?>
    <?= $this->fetch('css') ?>
    <?= $this->fetch('script') ?>
</head>
<body>
    
    <main class="main">
        <div class="container">
            <?= $this->Flash->render() ?>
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
                            <a href="../products/" class="cs-li-link dropdown-toggle" data-bs-toggle="dropdown">
                                PRODUCTS
                            </a>
                            <ul class="dropdown-menu cs-dropdown">
                                <li><a class="cs-dropdown-item" href="../products/sweet">Sweet</a></li>
                                <li><a class="cs-dropdown-item" href="../products/salty">Salty</a></li>
                                <li><a class="cs-dropdown-item" href="../products/newarrivals/">New Arrivals</a></li>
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

     

            </div>
        </header>
            <?= $this->fetch('content') ?>
        </div>
    </main>
    <footer>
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
    </footer>
</body>
</html>