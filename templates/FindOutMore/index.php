<!DOCTYPE html>
<html lang="en">

<head>
    <?= $this->Html->charset() ?>
    <title>About Us - Snack & Bold</title>
    <?= $this->Html->css(['normalize.min', 'milligram.min', 'fonts', 'cake', 'home', 'homepagestyle']) ?>
    <?= $this->Html->script('script') ?>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200&icon_names=search" />
    <link rel="stylesheet" href="webroot/css/homepagestyle.css">
    
    <style>
        .hero-about {
            background: linear-gradient(rgba(0,0,0,0.6), rgba(0,0,0,0.6)), url('data:image/svg+xml;utf8,<svg xmlns="http://www.w3.org/2000/svg" width="100" height="100" viewBox="0 0 100 100"><rect width="100" height="100" fill="%23f5a623"/></svg>');
            background-size: cover;
            background-position: center;
            color: white;
            text-align: center;
            padding: 100px 20px;
            margin-bottom: 60px;
        }
        
        .hero-about h1 {
            font-size: 3.5rem;
            margin-bottom: 20px;
            text-shadow: 2px 2px 4px rgba(0,0,0,0.5);
        }
        
        .hero-about p {
            font-size: 1.3rem;
            max-width: 700px;
            margin: 0 auto 30px;
        }
        
        .story-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 50px;
            align-items: center;
        }
        
        .story-image {
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
            width: 100%;             
            height: 80%;             
            max-height: 100%;         
            display: flex;          
        }

        .story-image img {
            display: block;           
            width: 100%;          
            height: 100%;          
            object-fit: cover;       
        }

        .story-section {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 20px 0; 
        }
        
        .story-content h2 {
            font-size: 2.5rem;
            margin-bottom: 20px;
            color: #333;
            font-weight: bold;
        }
        
        .story-content p {
            font-size: 1.5rem;
            line-height: 1.7;
            margin-bottom: 20px;
            color: #666;
        }
        
        .values-section {
            background-color: #f9f9f9;
            padding: 80px 20px;
            margin-bottom: 80px;
        }
        
        .values-container {
            max-width: 1200px;
            margin: 0 auto;
        }
        
        .section-title {
            text-align: center;
            font-size: 2.5rem;
            margin-bottom: 50px;
            color: #333;
            font-weight: bold;
        }
        
        .values-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 40px;
        }
        
        .value-card {
            background: white;
            padding: 40px 30px;
            border-radius: 10px;
            text-align: center;
            box-shadow: 0 5px 15px rgba(0,0,0,0.05);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }
        
        .value-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 15px 30px rgba(0,0,0,0.1);
        }
        
        .value-icon {
            font-size: 3rem;
            color: #f5a623;
            margin-bottom: 20px;
        }
        
        .value-card h3 {
            font-size: 1.5rem;
            margin-bottom: 15px;
            color: #333;
        }
        
        .value-card p {
            color: #666;
            line-height: 1.6;
        }
        
        .how-it-works {
            max-width: 1200px;
            margin: 0 auto 80px;
            padding: 0 20px;
        }
        
        .steps-container {
            display: flex;
            justify-content: space-between;
            position: relative;
            margin-top: 50px;
        }
        
        .steps-container::before {
            content: '';
            position: absolute;
            top: 40px;
            left: 10%;
            right: 10%;
            height: 3px;
            background: #f5a623;
            z-index: 1;
        }
        
        .step {
            text-align: center;
            position: relative;
            z-index: 2;
            flex: 1;
            padding: 0 15px;
        }
        
        .step-number {
            width: 80px;
            height: 80px;
            background: #f5a623;
            color: white;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.8rem;
            font-weight: bold;
            margin: 0 auto 20px;
        }
        
        .step h3 {
            font-size: 1.3rem;
            margin-bottom: 15px;
            color: #333;
        }
        
        .step p {
            color: #666;
            line-height: 1.6;
        }
        
        .testimonials {
            background-color: #333;
            color: white;
            padding: 80px 20px;
            margin-bottom: 80px;
        }
        
        .testimonials-container {
            max-width: 1200px;
            margin: 0 auto;
        }
        
        .testimonials-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 30px;
        }
        
        .testimonial-card {
            background: rgba(255,255,255,0.1);
            padding: 30px;
            border-radius: 10px;
        }
        
        .testimonial-text {
            font-style: italic;
            margin-bottom: 20px;
            line-height: 1.6;
        }
        
        .testimonial-author {
            display: flex;
            align-items: center;
        }
        
        .author-avatar {
            width: 50px;
            height: 50px;
            border-radius: 50%;
            background: #f5a623;
            margin-right: 15px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
        }
        
        .author-info h4 {
            font-weight: bold;
            color: #fff;
            margin: 0;
            font-size: 1.1rem;
        }
        
        .author-info p {
            margin: 0;
            opacity: 0.8;
            font-size: 0.9rem;
        }
        
        .cta-section {
            text-align: center;
            padding: 80px 20px;
            background: linear-gradient(135deg, #f5a623 0%, #f5d423 100%);
            color: white;
            margin-bottom: 80px;
        }
        
        .cta-section h2 {
            font-size: 2.5rem;
            margin-bottom: 20px;
        }
        
        .cta-section p {
            font-size: 1.2rem;
            max-width: 600px;
            margin: 0 auto 30px;
        }
        
        .cta-button {
            display: inline-block;
            background: white;
            color: #f5a623;
            padding: 15px 40px;
            border-radius: 30px;
            font-weight: bold;
            text-decoration: none;
            font-size: 1.1rem;
            transition: all 0.3s ease;
        }
        
        .cta-button:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 20px rgba(0,0,0,0.2);
        }
        
        .snack-tips {
            background-color: #fff8f0;
            padding: 80px 20px;
            margin-bottom: 80px;
        }

        .snack-tips-container {
            max-width: 1200px;
            margin: 0 auto;
        }

        .snack-tips .section-title {
            text-align: center;
            font-size: 2.5rem;
            color: #333;
            font-weight: bold;
            margin-bottom: 50px;
        }

        .tips-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 40px;
        }

        .tip-card {
            background: white;
            border-radius: 15px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.05);
            padding: 30px;
            text-align: left;
            transition: all 0.3s ease;
        }

        .tip-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 10px 25px rgba(0,0,0,0.1);
        }

        .tip-icon {
            font-size: 2.5rem;
            color: #f5a623;
            margin-bottom: 15px;
        }

        .tip-card h3 {
            font-size: 1.4rem;
            color: #333;
            margin-bottom: 10px;
        }

        .tip-card p {
            color: #666;
            font-size: 1rem;
            line-height: 1.6;
        }
        
        @media (max-width: 768px) {
            .story-grid,
            .values-grid,
            .testimonials-grid {
                grid-template-columns: 1fr;
            }
            
            .steps-container {
                flex-direction: column;
            }
            
            .steps-container::before {
                display: none;
            }
            
            .step {
                margin-bottom: 40px;
            }
            
            .tips-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>

<body>
    <!-- Our Story Section -->
    <section class="story-section">
        <div class="story-grid">
            <div class="story-content">
                <h2>From Cravings to Creation</h2>
                <p>Snack & Bold was born from a simple late-night craving. Our founder, Alex, found himself wanting quality snacks delivered quickly without compromise. After countless disappointing experiences with existing services, he decided to create the solution himself.</p>
                <p>What started as a small operation in a home kitchen has grown into a premier snack delivery service with a carefully curated selection of the finest treats. We partner directly with producers to ensure freshness, quality, and fair prices.</p>
                <p>Our mission is simple: to deliver bold flavors and satisfy cravings with speed, quality, and a smile.</p>
            </div>
            <div class="story-image">
                <?= $this->Html->image('about-story.jpg', ['alt' => 'Our story']) ?>
            </div>
        </div>
    </section>

    <!-- Our Values Section -->
    <section class="values-section">
        <div class="values-container">
            <h2 class="section-title">Our Values</h2>
            <div class="values-grid">
                <div class="value-card">
                    <div class="value-icon">
                        <i class="fas fa-shipping-fast"></i>
                    </div>
                    <h3>Lightning Fast Delivery</h3>
                    <p>We understand that when you're craving snacks, you want them now. That's why we've optimized our delivery routes to get your favorites to you in record time.</p>
                </div>
                <div class="value-card">
                    <div class="value-icon">
                        <i class="fas fa-star"></i>
                    </div>
                    <h3>Curated Quality</h3>
                    <p>Every product in our catalog is carefully selected for taste, quality, and uniqueness. We taste-test everything so you don't have to worry about disappointment.</p>
                </div>
                <div class="value-card">
                    <div class="value-icon">
                        <i class="fas fa-heart"></i>
                    </div>
                    <h3>Customer Obsession</h3>
                    <p>Your satisfaction is our top priority. From our easy-to-use website to our responsive customer service team, every aspect of our business is designed with you in mind.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- How It Works Section -->
    <section class="how-it-works">
        <h2 class="section-title">How It Works</h2>
        <div class="steps-container">
            <div class="step">
                <div class="step-number">1</div>
                <h3>Browse & Select</h3>
                <p>Explore our wide variety of snacks from classic favorites to bold new discoveries. Filter by category, dietary needs, or flavor profile.</p>
            </div>
            <div class="step">
                <div class="step-number">2</div>
                <h3>Customize Your Order</h3>
                <p>Mix and match to create the perfect snack selection. Build variety packs or stock up on your favorites with our flexible ordering system.</p>
            </div>
            <div class="step">
                <div class="step-number">3</div>
                <h3>Fast Delivery</h3>
                <p>We prepare and dispatch your order within hours. Track your delivery in real-time and know exactly when your snacks will arrive.</p>
            </div>
            <div class="step">
                <div class="step-number">4</div>
                <h3>Enjoy & Repeat</h3>
                <p>Satisfy your cravings and discover new favorites. Save your preferences for even faster reordering next time.</p>
            </div>
        </div>
    </section>

    <!-- Testimonials Section -->
    <section class="testimonials">
        <div class="testimonials-container">
            <h2 style="color: white;" class="section-title">What Our Customers Say</h2>
            <div class="testimonials-grid">
                <div class="testimonial-card">
                    <p class="testimonial-text">"Snack & Bold has completely changed my snack game. The variety is incredible and delivery is always faster than promised!"</p>
                    <div class="testimonial-author">
                        <div class="author-avatar">JS</div>
                        <div class="author-info">
                            <h4>Jamie Smith</h4>
                            <p>Regular Customer</p>
                        </div>
                    </div>
                </div>
                <div class="testimonial-card">
                    <p class="testimonial-text">"As someone with dietary restrictions, finding tasty snacks used to be a challenge. Snack & Bold makes it easy with their clear filtering system."</p>
                    <div class="testimonial-author">
                        <div class="author-avatar">TM</div>
                        <div class="author-info">
                            <h4>Taylor Morgan</h4>
                            <p>Gluten-Free Foodie</p>
                        </div>
                    </div>
                </div>
                <div class="testimonial-card">
                    <p class="testimonial-text">"The quality is consistently excellent. I've discovered so many new favorite snacks through their curated selections. Highly recommend!"</p>
                    <div class="testimonial-author">
                        <div class="author-avatar">RC</div>
                        <div class="author-info">
                            <h4>Riley Chen</h4>
                            <p>Snack Enthusiast</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Snack Tips & Recipes Section -->
    <section class="snack-tips">
        <div class="snack-tips-container">
            <h2 class="section-title">Snack Tips & Recipes</h2>
            <div class="tips-grid">
                <div class="tip-card">
                    <div class="tip-icon"><i class="fas fa-cookie-bite"></i></div>
                    <h3>DIY Trail Mix Perfection</h3>
                    <p>Combine your favorite nuts, dried fruits, and a touch of chocolate chips for a balanced, energizing snack. Pro tip: add coconut flakes for a tropical twist!</p>
                </div>
                <div class="tip-card">
                    <div class="tip-icon"><i class="fas fa-blender"></i></div>
                    <h3>Sweet & Savory Popcorn</h3>
                    <p>Melt butter with a drizzle of honey and a pinch of sea salt. Pour over freshly popped popcorn for a movie-night favorite that balances sweet and salty perfectly.</p>
                </div>
                <div class="tip-card">
                    <div class="tip-icon"><i class="fas fa-apple-alt"></i></div>
                    <h3>Healthy Crunch Hack</h3>
                    <p>Slice apples thin and bake them at low heat for 2 hours. Sprinkle cinnamon for a guilt-free, crispy treat that pairs beautifully with peanut butter.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="cta-section">
        <h2>Ready to Experience Snack & Bold?</h2>
        <p>Join thousands of satisfied customers and discover your next favorite snack today</p>
        <a href="../products/" class="cta-button">Start Shopping Now</a>
    </section>
</body>
</html>