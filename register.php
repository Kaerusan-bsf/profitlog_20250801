<?php
// まだログインしていない人用の登録画面なので
// セッション開始や check_session_id() は不要です
?>
<!DOCTYPE html>
<html lang="ja">
<head>
  <meta charset="UTF-8">
  <title>New user registration</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-LN+7fdVzj6u52u30Kp6M/trliBMCMKTyK833zpbD+pXdCLuTusPj697FH4R/5mcr" crossorigin="anonymous">
</head>
<body>
  <div class="container-sm my-5">
    <h1 class="display-6 mb-3">New user registration</h1>

    <!-- 送信先を register_act にする -->
    <form action="register_act.php" method="POST">
      <div>
          <label class="form-label mb-1">Username</label>
          <input type="text" name="username" class="form-control" required>
      </div>
      <div>
          <label class="form-label mb-1">Password</label>
          <input type="password" name="password" class="form-control" required>
      </div>
      <button type="submit" class="btn btn-light mt-1">Register</button>
    </form>

    <!-- すでにアカウントがある人用リンク -->
    <p><a href="login.php">login is here</a></p>
  </div>
</body>
</html>
