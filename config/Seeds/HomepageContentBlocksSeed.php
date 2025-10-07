<?php
declare(strict_types=1);

use Migrations\AbstractSeed;

class HomepageContentBlocksSeed extends AbstractSeed
{
    public function run(): void
    {
        $data = [
            // HERO SECTION
            [
                'parent' => 'home',
                'label' => 'Home Hero Title',
                'description' => 'Main hero title on homepage',
                'slug' => 'home-hero-title',
                'type' => 'text',
                'value' => 'Your favourite snacks, delivered fast',
            ],
            [
                'parent' => 'home',
                'label' => 'Home Hero Subtitle',
                'description' => 'Subtext under hero title',
                'slug' => 'home-hero-subtitle',
                'type' => 'html',
                'value' => 'Browse the menu, add to cart, and checkout — all in your browser.',
            ],
            [
                'parent' => 'home',
                'label' => 'Home Hero Button',
                'description' => 'Text for the hero call-to-action button',
                'slug' => 'home-hero-button',
                'type' => 'text',
                'value' => 'Shop Now!',
            ],

            // ABOUT SECTION
            [
                'parent' => 'home',
                'label' => 'About Section Title',
                'description' => 'Title for the ABOUT section',
                'slug' => 'about-section-title',
                'type' => 'text',
                'value' => 'OUR STORY',
            ],
            [
                'parent' => 'home',
                'label' => 'About Heading',
                'description' => 'Heading for ABOUT text',
                'slug' => 'about-heading',
                'type' => 'text',
                'value' => 'Welcome to Salty & Bold',
            ],
            [
                'parent' => 'home',
                'label' => 'About Paragraph 1',
                'description' => 'First paragraph of about section',
                'slug' => 'about-paragraph-1',
                'type' => 'html',
                'value' => 'At Salty & Bold, we believe that snacking should be an experience, not just a necessity. Founded in 2020, our mission has been to source and create the most exceptional snacks from around the world, delivering them directly to your door.',
            ],
            [
                'parent' => 'home',
                'label' => 'About Paragraph 2',
                'description' => 'Second paragraph of about section',
                'slug' => 'about-paragraph-2',
                'type' => 'html',
                'value' => 'We work directly with artisan producers and small-batch manufacturers to bring you unique flavors and high-quality ingredients you won’t find anywhere else. From savory to sweet, traditional to innovative, our curated selection promises to delight your taste buds.',
            ],
            [
                'parent' => 'home',
                'label' => 'About Paragraph 3',
                'description' => 'Third paragraph of about section',
                'slug' => 'about-paragraph-3',
                'type' => 'html',
                'value' => 'Our commitment extends beyond great snacks — we’re dedicated to sustainability, ethical sourcing, and creating positive impact in our community.',
            ],

            // ABOUT IMAGES
            [
                'parent' => 'home',
                'label' => 'About Image 1',
                'description' => 'First about image',
                'slug' => 'about-image-1',
                'type' => 'image',
            ],
            [
                'parent' => 'home',
                'label' => 'About Image 2',
                'description' => 'Second about image',
                'slug' => 'about-image-2',
                'type' => 'image',
            ],
            [
                'parent' => 'home',
                'label' => 'About Image 3',
                'description' => 'Third about image',
                'slug' => 'about-image-3',
                'type' => 'image',
            ],

            // BEST SELLERS TITLE
            [
                'parent' => 'home',
                'label' => 'Best Sellers Title',
                'description' => 'Title for the BEST SELLERS section',
                'slug' => 'best-sellers-title',
                'type' => 'text',
                'value' => 'BEST SELLERS',
            ],
        ];

        $table = $this->table('content_blocks');
        $table->insert($data)->save();
    }
}
