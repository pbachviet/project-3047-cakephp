<?php

require_once("connection.php");

/**
 * @var PDO $dbh
 */

if (!empty($_GET["id"])) {
    $query = "DELETE FROM `Users` WHERE `id` = :id";
    $stmt = $dbh->prepare($query);

    try {
        $stmt->execute([
            'id' => $_GET["id"]
        ]);
        header('Location: ' . $_SERVER['HTTP_REFERER']);
    } catch (PDOException $e) {
        header('HTTP/1.1 400 Bad Request');
        header('Content-Type:text/plain');

        $err = $stmt->errorInfo();
        echo "Error deleting record from database – contact System Administrator\n";
        echo "Error is: " . $err[2];
    }
}
