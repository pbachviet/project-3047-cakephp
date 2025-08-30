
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
    <title>Inquiry Store page</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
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


        /*
        <?php foreach ($users as $user): ?>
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
        <?php endforeach; ?>
        */


        </tbody>
    </table>
</div>
</body>
</html>

