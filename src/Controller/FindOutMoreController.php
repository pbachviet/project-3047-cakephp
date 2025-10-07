<?php
declare(strict_types=1);

namespace App\Controller;

class FindOutMoreController extends AppController
{
    public function initialize(): void
    {
        parent::initialize();
        $this->loadComponent('Flash'); 
    }

    public function index()
    {
        $features = [
            [
                'icon' => 'fa-solid fa-truck-fast',
                'title' => 'Lightning-Fast Delivery',
                'description' => 'Your cravings shouldn’t wait. We deliver fresh snacks right to your doorstep within hours.'
            ],
            [
                'icon' => 'fa-solid fa-cookie-bite',
                'title' => 'Premium Quality',
                'description' => 'Every product we stock is handpicked and tested for freshness, taste, and quality.'
            ],
            [
                'icon' => 'fa-solid fa-heart',
                'title' => 'Made with Love',
                'description' => 'From local bakers to global brands, we celebrate the craft and passion behind every snack.'
            ],
            [
                'icon' => 'fa-solid fa-mobile-screen',
                'title' => 'Seamless Ordering',
                'description' => 'Order online easily through our intuitive platform — built for snack lovers, by snack lovers.'
            ]
        ];

        $this->set(compact('features'));
    }
}
