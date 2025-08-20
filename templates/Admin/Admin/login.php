<?php
$this->Html->css('homepage-style.css', ['block' => true]);
?>

<div class="container">

<header class="nav">
    <a href="/" class="logo">
        <span class="tag">Salty & Bold</span>
    </a>
    <div class="spacer"></div>
</header>

<main style="max-width: 400px; margin: 2rem auto; padding: 2rem; background: #fff; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.1);">
    
    <div class="admin-login">
        <?= $this->Flash->render() ?>
        
        <h2 style="text-align: center; color: #000; margin-bottom: 1.5rem;">Admin Login</h2>
        
        <?= $this->Form->create() ?>
            <div style="margin-bottom: 1rem;">
                <?= $this->Form->control('email', [
                    'label' => ['text' => 'Email Address', 'style' => 'color: #000; font-weight: bold;'],
                    'required' => true,
                    'placeholder' => "Enter Email",
                    'style' => 'width: 100%; padding: 12px; border: 1px solid #ddd; border-radius: 4px; background: #f6f6f6;',
                    'class' => 'search-input'
                ]) ?>
            </div>
            
            <div style="margin-bottom: 1.5rem;">
                <?= $this->Form->control('password', [
                    'label' => ['text' => 'Password', 'style' => 'color: #000; font-weight: bold;'],
                    'required' => true,
                    'placeholder' => 'Enter Password',
                    'type' => 'password',
                    'style' => 'width: 100%; padding: 12px; border: 1px solid #ddd; border-radius: 4px; background: #f6f6f6;',
                    'class' => 'search-input'
                ]) ?>
            </div>
            
            <?= $this->Form->submit(__('Login'), [
                'style' => 'width: 100%; padding: 12px; background: #DAA520; color: #fff; border: none; 
                            border-radius: 4px; font-weight: bold; cursor: pointer; font-size: 18px; line-height: -200x; text-align: center;',
                'class' => 'btn-primary'
            ]) ?>
        <?= $this->Form->end() ?>
    </div>
    
</main>


<footer class="footer">
    <div class="footer-container">
        <p>&copy; 2025 Salty & Bold. All rights reserved.</p>
    </div>
</footer>

</div>


