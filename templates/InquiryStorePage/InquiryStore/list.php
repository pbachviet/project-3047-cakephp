<?php
/*
require_once("connection.php");

// 执行查询
$stmt = $dbh->prepare("SELECT * FROM `user`");
$stmt->execute();

// 获取结果
$users = $stmt->fetchAll(PDO::FETCH_ASSOC);
*/
?>

<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="UTF-8">
    <title>Salty & Bold</title>

    <!-- Bootstrap 基础样式 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- 自定义 CSS -->
    <link rel="stylesheet" href="webroot/css/InquiryStorePage.css?v=1">
    <link rel="stylesheet" href="webroot/css/homepagestyle.css">

    <!-- 字体与图标 -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200&icon_names=search" />
</head>


<body>


<!-- 导航页 -->
<header>
    <div class="nav">
        <a class="logo" href="">
            <?= $this->Html->image('saltynsnacklogo.png', ['alt' => 'SnackShop Logo', 'width' => '50', 'height' => '50']) ?>
            <span class="tag">Snack & Bold</span>
        </a>

        <div class="cs-ul-wrapper">
            <ul id="cs-expanded" class="cs-ul" aria-expanded="false">
                <li class="cs-li">
                    <a href="" class="cs-li-link">FIND OUT MORE</a>
                </li>
                <li class="cs-li">
                    <a href="" class="cs-li-link">PRODUCTS</a>
                </li>
                <li class="cs-li">
                    <a href="../inquirypage/" class="cs-li-link">CONTACT US</a>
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



<div class="container mt-4">
    <h2>Inquiry Store Page</h2>


    <table class="table table-striped">
        <thead>
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Email</th>
            <th>Phone Number</th>
            <th>Request</th>
        </tr>
        </thead>
        <tbody>

        <!-- No data available -->
        <tr>
            <td colspan="5" class="text-center">No data available.</td>
        </tr>

        </tbody>
    </table>
</div>



<!-- 尾页 -->
<footer class="footer">
    <div class="footer-container text-center">
        <p>© 2025 Snack & Bold. All rights reserved.</p>

        <nav class="footer-nav mb-2">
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
</body>




<?php /* foreach ($users as $user): ?>
            <tr>
                <td><?= htmlspecialchars($user['id']) ?></td>
                <td><?= htmlspecialchars($user['name']) ?></td>
                <td><?= htmlspecialchars($user['email']) ?></td>
                <td><?= htmlspecialchars($user['phone']) ?></td>
                <td>
                    <a href="view.php?id=<?= $user['id'] ?>" class="btn btn-sm btn-primary">查看</a>
                    <a href="edit.php?id=<?= $user['id'] ?>" class="btn btn-sm btn-warning">编辑</a>
                    <a href="delete.php?id=<?= $user['id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('确定删除吗？')">删除</a>
                </td>
            </tr>
        <?php endforeach; */ ?>









<style>
    :root{
        --bg:#0b0f14;--text: #0e0000;--muted:#9fb0c3;--brand:#7c5cff;--brand-2:#65e5a2;--danger:#ff6b6b;--line:#202a35;
    }
    *{box-sizing:border-box}
    html,body{
        height:100%;
        margin: 0;
        padding: 0;}
    body{margin:0; background:linear-gradient(#f6f6f6 100%); color:var(--text); font:16px/1.5 system-ui, -apple-system,Segoe UI,Roboto,Ubuntu,Cantarell,Noto Sans,"Helvetica Neue",Arial}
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
        margin: 0;
    }
    .nav{display:flex; align-items:center; gap:16px; justify-content:space-between; padding:14px 14px}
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
        margin-top: 15px;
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

    .cs-li-link:hover {
        color: #FFC000;
    }

    /* Hero */
    .hero {
        margin-top: 0;
        padding: 36px 24px;
        background-image: url('../img/background.png');
        background-size: cover;
        background-repeat: no-repeat;
        background-attachment: fixed;
        background-size: cover;
        background-position: center;
        min-height: 300px;
        display: flex;
        flex-direction: column;
        justify-content: center;
        align-items: center;
        text-align: center;
        position: relative;
        color: #ffffff;
        background-color: rgba(0, 0, 0, 0.4);
    }

    .hero p {
        position: relative;
        z-index: 2;
        max-width: 800px;
        margin: 0 auto;
        color: rgba(255, 255, 255, 0.9);
        text-shadow: 1px 1px 2px rgba(0, 0, 0, 0.5);
    }

    .hero h1 {
        margin: 0 0 10px;
        font-size: clamp(24px, 4vw, 36px);
        color: white;
        text-shadow: 1px 1px 3px rgba(0, 0, 0, 0.5);
    }

    .hero button {
        background: #ff9800;
        margin-top: 20px;
        border: none;
        border-radius: 4px;
        cursor: pointer;
        font-size: medium;
    }

    .hero button:hover {
        background: #e68900;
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
        border: none;
        border-radius: 4px;
        cursor: pointer;
    }
    .product button:hover {
        background: #e68900;
    }

    .category {
        display: block;
        color: #FFC000;
        font-weight: bold;
        font-size: 24px;
        text-align: center;
    }

    .footer {
        background: #000;
        color: #fff;
        padding: 20px 24px;
        margin-top: 40px;
        text-align: center;
    }

    .footer-container {
        max-width: 1100px;
        margin: 0 auto;
    }

    .footer p {
        margin: 10px;
        font-size: 14px;
        color: #aaa;
    }

    .footer-nav {
        display: flex;
        justify-content: center;
        gap: 20px;
        margin-bottom: 12px;
    }

    .footer-nav a {
        color: #fff;
        text-decoration: none;
        font-size: 14px;
        transition: color 0.3s;
    }

    .footer-nav a:hover {
        color: #FFC000;
    }

    .footer-social {
        display: flex;
        justify-content: center;
        gap: 20px;
    }

    .footer-social a {
        color: #fff;
        font-size: 20px;
        transition: color 0.3s;
    }

    .footer-social a:hover {
        color: #FFC000;
    }

    .login {
        color: #000000;
    }

    .seasonal-header {
        text-align: left;
        padding: 20px;
        margin: 20px 0;
    }

    * {box-sizing: border-box;}
    .mySlides {display: none;}
    img {vertical-align: middle;}
</style>
