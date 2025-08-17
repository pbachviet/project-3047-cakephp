<!DOCTYPE html>
<html lang="en">
    <head>
        <?= $this->Html->charset() ?>
        <title>Salty & Bold</title>
        <?= $this->Html->css(['normalize.min', 'milligram.min', 'fonts', 'cake', 'home']) ?>
        <?= $this->Html->script('script') ?>

        <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200&icon_names=search" />

        <style>
            :root{
            --bg:#0b0f14;--card:#131a22;--card-2:#0f141b;--text:#eef2f7;--muted:#9fb0c3;--brand:#7c5cff;--brand-2:#65e5a2;--danger:#ff6b6b;--line:#202a35;
            }
            *{box-sizing:border-box}
            html,body{height:100%; margin: 0; padding: 0;}
            body{margin:0;background:linear-gradient(#f6f6f6 100%);color:var(--text);font:16px/1.5 system-ui,-apple-system,Segoe UI,Roboto,Ubuntu,Cantarell,Noto Sans,"Helvetica Neue",Arial}
            a{color:inherit}
            .container{
                max-width:1100px;
                margin:0 auto;
                padding:24px
            }

            /* Header */
            header {
                position: sticky;
                z-index: 50;
                background: #000000;
                backdrop-filter: saturate(120%) blur(10px);
            }            
            .nav{display:flex; align-items:center; gap:16px; justify-content:space-between; padding:14px 24px}
            .logo{display:flex; align-items:center; gap:12px;text-decoration:none}
            .logo svg{width:36px; height:36px}
            .tag{font-weight:700; letter-spacing:.3px; color: #D4AF37}
            .spacer{flex:1}

            .search {
                --padding: 24px;

                width: max-content;
                height: 50px;
                display: flex;
                align-items: center;
                padding: var(--padding);
                border-radius: 28px;
                background: #f6f6f6;
                transition: background 0.25s;
            }

            .search:focus-within {
                box-shadow: none;
            }

            .search-input {
                font-size: 16px;
                color: #333333;
                outline: none;
                border: none !important;
                background: transparent;
                width: 360px;
                margin-top: var(--padding);
                margin-bottom: var(--padding);
                box-shadow: none
            }

            .search-icon {
                color: rgba(0, 0, 0, 0.5);
            }           
         
            .cs-ul-wrapper {
                flex: 1;                        
                display: flex;
                justify-content: center;         
            }

            .cs-ul {
                list-style: none;
                display: flex;                  
                gap: 30px;                       
                padding: 0;
                margin: 0;
            }

            .cs-li-link {
                text-decoration: none;
                color: #ffffff;
                font-weight: bold;
            }

            /* Hero */
            .hero{
                padding:36px 24px;
            }
            .hero h1 {
                margin:0 0 10px;
                font-size:clamp(24px,4vw,36px)
            }
            .hero p {
                margin:0;
                color:var(--muted)
            }

            .product-list {
                display: grid;
                grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
                gap: 1rem;
                padding: 1rem;
            }
            .product {
                background: #fff;
                padding: 1rem;
                border-radius: 8px;
                box-shadow: 0 2px 5px rgba(0,0,0,0.1);
                text-align: center;
            }
            .product img {
                max-width: 120px;
                height: 120px;
                object-fit: cover;
                border-radius: 6px;
                margin-bottom: 0.5rem;
            }
            .product h3 {
                margin: 0.5rem 0;
            }
            .product p {
                margin: 0.5rem 0;
                font-weight: bold;
                color: #000000
            }
            .product button {
                background: #ff9800;
                color: #fff;
                border: none;
                padding: 0.5rem 1rem;
                border-radius: 4px;
                cursor: pointer;
            }
            .product button:hover {
                background: #e68900;
            }

            /* Footer */
            footer {
                padding:32px 24px;
                color:var(--muted);
                text-align:center;
                border-top:1px solid var(--line)
            }
        </style>
    
    </head>


    <body>
        <header>
            <div class="nav">
                <a class="logo" href="#">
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
                            <a href="" class="cs-li-link">
                                CONTACT US 
                            </a>
                        </li>   
                    </ul>
                </div>

                <form>
                    <div class="search">
                        <span class="search-icon material-symbols-outlined">search</span>
                        <input class="search-input" type="search" placeholder="Search for any product">
                    </div>
                </form>      
                        
            </div>
        </header>

        <section class="hero container">
            <h1>Your favourite snacks, delivered fast</h1>
            <p>Browse the menu, add to cart, and checkout — all in your browser.</p>
        </section>

        <section class="product-list">
            <div class="product">
                <?= $this->Html->image('chip.png', ['alt' => 'Potato Chips']) ?>
                <h3>Potato Chips</h3>
                <p>$3.50</p>
                <button>Add to Cart</button>
            </div>
            <div class="product">
                <?= $this->Html->image('chocolate.png', ['alt' => 'Chocolate Bar']) ?>
                <h3>Chocolate Bar</h3>
                <p>$2.00</p>
                <button>Add to Cart</button>
            </div>
            <div class="product">
                <?= $this->Html->image('popcorn.png', ['alt' => 'Popcorn']) ?>
                <h3>Popcorn</h3>
                <p>$1.50</p>
                <button>Add to Cart</button>
            </div>
        </section>

        <footer>
            <p>© <span id="year"></span> SnackShop </p>
        </footer>
    </body>
</html>
