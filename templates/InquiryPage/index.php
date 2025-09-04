<?php

use Cake\Core\Configure;

?>
<!DOCTYPE html>
<html>
    <head>
        <?= $this->Html->charset() ?>
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Inquiry Page</title>

        <script src = "https://www.google.com/recaptcha/api.js"></script>

        <link rel="stylesheet" href="webroot/css/InquiryPage.css">
        <link rel="stylesheet" href="webroot/css/homepagestyle.css">


        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
        <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200&icon_names=search" />
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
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


  <section class="hero">
    <h1>Welcome To the Inquiry Page</h1>
    <p>Your ideas are really important to us</p>
    <p>Please communicate with us</p>
  </section>

    <div class = "InquiryForm" ?>
      <div class = "InquiryText"?>
        <?= $this->Form->create() ?>
        <?= $this->Form->control('username', [
          'type' => 'text',
          'label' => 'Your name',
          'placeholder'=>'please enter your name',
          'class'=>'form-control']) ?>
          <?= $this->Form->control('email', [
            'type' => 'text',
            'label' => 'Your Email',
            'placeholder'=>'please enter your email',
            'class'=>'form-control']) ?>
            <?= $this->Form->control('phone', [
              'type' => 'tel',
              'label' => 'Your phone number',
              'placeholder'=>'please enter your phone number',
              'class'=>'form-control' ]) ?>
              <?= $this->Form->control('inquiry', [
                'type' => 'textarea',
                'label' => 'Your request',
                'placeholder'=>'please speak out your thought',
                'class'=>'form-control' ]) ?>
                <div class = "g-recaptcha" data-sitekey="<?=Configure::read('Recaptcha.SiteKey')?>"></div>
                <?= $this->Form->button(__('Submit')) ?> 
                <?= $this->Form->end() ?>
              </div>
            </div>
          </body>

</html>