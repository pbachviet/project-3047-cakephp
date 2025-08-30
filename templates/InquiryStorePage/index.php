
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

    <!-- 基础样式 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="webroot/css/InquiryStorePage.css">

    <!-- CakePHP Helper 引入的样式和脚本 -->
    <?= $this->Html->css(['normalize.min', 'milligram.min', 'fonts', 'cake', 'home']) ?>
    <?= $this->Html->script('script') ?>

    <!-- 字体与图标 -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200&icon_names=search" />
</head>


<body>
<div class="container mt-4">
    <h2>Inquiry Store page</h2>

    <table class="table table-striped">
        <thead>
        <tr>
            <th>ID</th>
            <th>name</th>
            <th>email</th>
            <th>phone number</th>
            <th>request</th>
        </tr>
        </thead>
        <tbody>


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



        </tbody>
    </table>
</div>
</body>
</html>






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




