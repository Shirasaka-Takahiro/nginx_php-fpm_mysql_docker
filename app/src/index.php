<?php session_start(); 

//ユーザー一覧を取得
require_once './get_all_users.php';

?>

<!DOCTYPE html>
<html lang="ja">
<head>
  <meta charset="UTF-8">
  <title>ユーザー一覧ページ</title>
  <link rel="stylesheet" href="./css/user_list.css">
</head>
<body>
  <div class="container">
    <h2>ユーザー一覧</h2>
    <table>
      <thead>
        <tr>
          <th>ID</th>
          <th>ユーザー名</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($users as $user): ?>
        <tr>
          <td><?= htmlspecialchars($user['id']) ?></td>
          <td><?= htmlspecialchars($user['name']) ?></td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</body>
</html>