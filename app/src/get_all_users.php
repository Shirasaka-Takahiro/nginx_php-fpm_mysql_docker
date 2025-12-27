<?php

//DBへ接続
require_once "./common/db_connect.php";
$dbh = db_connect();

//すべてのユーザーを取得
$sql = ("SELECT * FROM users ORDER BY id DESC");
$stmt = $dbh->prepare($sql);
$stmt->execute();
$users = $stmt->fetchAll();

?>