<?php
$db_hostname = "localhost";
$db_username = "fit3047_inquiriescontrollerpage";
$db_password = "fit3047_inquiriescontrollerpage";
$db_name = "fit3047_inquiriescontrollerpage";

$dsn = "mysql:host=$db_hostname;dbname=$db_name";
$dbh = new PDO($dsn, "$db_username", "$db_password");
