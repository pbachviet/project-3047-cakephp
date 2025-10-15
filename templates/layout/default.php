<!DOCTYPE html>
<html>
<head>
    <?= $this->Html->charset() ?>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= $cakeDescription ?>: <?= $this->fetch('title') ?></title>
    <?= $this->Html->meta('icon') ?>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://kit.fontawesome.com/a076d05399.js" crossorigin="anonymous"></script>
    <?= $this->Html->css(['normalize.min', 'milligram.min', 'fonts', 'cake', 'homepagestyle']) ?>
    <?= $this->fetch('meta') ?>
    <?= $this->fetch('css') ?>
    <?= $this->fetch('script') ?>
    
    <style>
        .elegant-header {
            background: linear-gradient(135deg, #0c0c0c 0%, #1a1a1a 100%);
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.5);
            position: sticky;
            top: 0;
            z-index: 1000;
            border-bottom: 1px solid rgba(255, 255, 255, 0.05);
        }

        .header-container {
            max-width: 1200px;
            margin: auto;
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 15px 30px;
        }

        .logo-section {
            display: flex;
            align-items: center;
            text-decoration: none;
            transition: transform 0.3s ease;
        }

        .logo-section:hover {
            transform: scale(1.03);
        }

        .logo-img {
            border-radius: 50%;
            margin-right: 12px;
            filter: drop-shadow(0 0 5px rgba(255, 179, 71, 0.3));
            transition: filter 0.3s ease;
        }

        .logo-section:hover .logo-img {
            filter: drop-shadow(0 0 8px rgba(255, 179, 71, 0.5));
        }

        .brand-name {
            font-size: 1.6rem;
            font-weight: 700;
            background: linear-gradient(90deg, #ffb347 0%, #ff914d 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            letter-spacing: 1.5px;
            text-transform: uppercase;
            position: relative;
        }

        .brand-name::after {
            content: "";
            position: absolute;
            bottom: -5px;
            left: 0;
            width: 100%;
            height: 2px;
            background: linear-gradient(90deg, #ffb347 0%, #ff914d 100%);
            transform: scaleX(0);
            transform-origin: right;
            transition: transform 0.3s ease;
        }

        .logo-section:hover .brand-name::after {
            transform: scaleX(1);
            transform-origin: left;
        }

        .main-nav ul {
            list-style: none;
            display: flex;
            gap: 35px;
            margin: 0;
            padding: 0;
        }

        .nav-link {
            text-decoration: none;
            color: #e0e0e0;
            font-weight: 600;
            letter-spacing: 0.8px;
            position: relative;
            padding: 8px 0;
            transition: color 0.3s ease;
        }

        .nav-link:hover {
            color: #ff914d;
        }

        .nav-link::after {
            content: "";
            display: block;
            width: 0%;
            height: 2px;
            background: linear-gradient(90deg, #ff914d, #ffb347);
            transition: width 0.4s cubic-bezier(0.22, 0.61, 0.36, 1);
            margin-top: 3px;
            position: absolute;
            bottom: 0;
            left: 0;
        }

        .nav-link:hover::after {
            width: 100%;
        }

        .login-btn {
            background: transparent;
            color: #ff914d;
            font-weight: 700;
            letter-spacing: 0.8px;
            text-transform: uppercase;
            padding: 10px 25px;
            border: 2px solid #ff914d;
            border-radius: 30px;
            text-decoration: none;
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
            z-index: 1;
        }

        .login-btn::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, #ff914d, #ffb347);
            transition: left 0.4s ease;
            z-index: -1;
        }

        .login-btn:hover {
            color: #111;
        }

        .login-btn:hover::before {
            left: 0;
        }

        /* Elegant Dark Footer */
        .elegant-footer {
            background: linear-gradient(135deg, #0a0a0a 0%, #151515 100%);
            border-top: 1px solid rgba(255, 255, 255, 0.05);
            padding: 40px 0 25px;
            margin-top: 50px;
        }

        .footer-container {
            max-width: 1200px;
            margin: 0 auto;
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 0 30px;
        }

        .footer-container p {
            margin: 0;
            color: #aaa;
            font-size: 0.9rem;
            letter-spacing: 0.5px;
        }

        .footer-nav {
            display: flex;
            gap: 25px;
        }

        .footer-nav a {
            color: #ccc;
            text-decoration: none;
            font-size: 0.9rem;
            position: relative;
            transition: color 0.3s ease;
        }

        .footer-nav a:hover {
            color: #ff914d;
        }

        .footer-nav a::after {
            content: "";
            position: absolute;
            bottom: -5px;
            left: 0;
            width: 0;
            height: 1px;
            background: #ff914d;
            transition: width 0.3s ease;
        }

        .footer-nav a:hover::after {
            width: 100%;
        }

        .footer-social {
            display: flex;
            gap: 20px;
        }

        .footer-social a {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.05);
            color: #ccc;
            text-decoration: none;
            transition: all 0.3s ease;
        }

        .footer-social a:hover {
            background: linear-gradient(135deg, #ff914d, #ffb347);
            color: #111;
            transform: translateY(-3px);
            box-shadow: 0 5px 15px rgba(255, 145, 77, 0.3);
        }
        
        .header-actions {
            display: flex;
            align-items: center;
            gap: 25px;
        }
        
        .cart-icon-button {
            position: relative;
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 10px 22px;
            background: rgba(255, 145, 77, 0.12);
            border: 1.5px solid rgba(255, 145, 77, 0.5);
            border-radius: 40px;
            color: #ffb347;
            font-weight: 600;
            text-decoration: none;
            letter-spacing: 0.7px;
            text-transform: uppercase;
            backdrop-filter: blur(6px);
            box-shadow: 0 0 8px rgba(255, 145, 77, 0.25);
            transition: all 0.35s ease;
        }
        
        .cart-icon-button i {
            font-size: 1.1rem;
            transition: transform 0.35s ease;
        }
        
        .cart-icon-button:hover {
            background: linear-gradient(90deg, #ff914d, #ffb347);
            color: #111;
            box-shadow: 0 0 18px rgba(255, 145, 77, 0.6);
            transform: translateY(-2px);
        }
        
        .cart-icon-button:hover i {
            transform: scale(1.15);
        }
        
        .cart-label {
            font-size: 0.9rem;
            font-weight: 700;
            letter-spacing: 0.5px;
        }
        
        .cart-count {
            position: absolute;
            top: -6px;
            right: -6px;
            background: #ff3838;
            color: #fff;
            font-size: 0.7rem;
            font-weight: 700;
            border-radius: 50%;
            width: 20px;
            height: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 0 10px rgba(255, 56, 56, 0.6);
            animation: cartPulse 1.8s infinite ease-in-out;
        }
        
        @keyframes cartPulse {
            0%, 100% {
                transform: scale(1);
                opacity: 1;
            }
            50% {
                transform: scale(1.15);
                opacity: 0.85;
            }
        }

        /* Responsive adjustments */
        @media (max-width: 768px) {
            .header-container {
                flex-direction: column;
                gap: 15px;
                padding: 15px 20px;
            }
            
            .main-nav ul {
                gap: 20px;
            }
            
            .footer-container {
                flex-direction: column;
                gap: 20px;
                text-align: center;
            }
            
            .footer-nav {
                flex-direction: column;
                gap: 15px;
            }
            
            .header-actions {
                gap: 15px;
            }
            
            .cart-icon-button {
                padding: 8px 16px;
                font-size: 0.85rem;
            }
        }
    </style>
</head>

<body>
    <div class="site-wrapper">
        <header class="elegant-header">
            <div class="header-container">
                <!-- Logo -->
                <a class="logo-section">
                    <?= $this->Html->link(
                        $this->Html->image('saltynsnacklogo.png', [
                            'alt' => 'SnackShop Logo',
                            'width' => '55',
                            'height' => '55',
                            'class' => 'logo-img'
                        ]) . ' <span class="brand-name">SNACK & BOLD</span>',
                        ['prefix' => false, 'controller' => 'Homepage', 'action' => 'index'],
                        ['escape' => false, 'class' => 'logo-section']
                    ) ?>
                </a>
        
                <!-- Navigation -->
                <nav class="main-nav">
                    <ul>
                        <li><?= $this->Html->link('FIND OUT MORE', ['prefix' => false, 'controller' => 'FindOutMore', 'action' => 'index'], ['class' => 'nav-link']) ?></li>
                        <li><?= $this->Html->link('PRODUCTS', ['prefix' => false, 'controller' => 'Products', 'action' => 'index'], ['class' => 'nav-link']) ?></li>
                        <li><?= $this->Html->link('CONTACT US', ['prefix' => false, 'controller' => 'InquiryPage', 'action' => 'index'], ['class' => 'nav-link']) ?></li>
                    </ul>
                </nav>
        
                <!-- Actions: Cart + Login -->
                <div class="header-actions">
                    <a href="<?= $this->Url->build(['controller' => 'Cart', 'action' => 'index']) ?>" class="cart-icon-button">
                        <i class="fa fa-shopping-cart"></i>
                        <span class="cart-label">Cart</span>
                        <span class="cart-count"><?= count($this->request->getSession()->read('Cart') ?? []) ?></span>
                    </a>
                    <a href="../admin/login/" class="login-btn">LOGIN</a>
                </div>
            </div>
        </header>


        <main class="main container">
            <?= $this->Flash->render() ?>
            <?= $this->fetch('content') ?>
        </main>

        <footer class="elegant-footer">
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