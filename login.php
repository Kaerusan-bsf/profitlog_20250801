<!DOCTYPE html>
<html lang="ja">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-LN+7fdVzj6u52u30Kp6M/trliBMCMKTyK833zpbD+pXdCLuTusPj697FH4R/5mcr" crossorigin="anonymous">
  <title>Profit_log List Login Screen</title>
</head>

<body>
  <div class="container-sm my-5">
    <form action="login_act.php" method="POST">
      <fieldset>
        <h1 class="display-6 mb-3">Profit_log List Login Screen</h1>
        <div>
          <label class="form-label mb-1">Username</label>
          <input type="text" name="username" class="form-control" required>
        </div>
        <div>
          <label class="form-label mb-1">Password</label>
          <input type="password" name="password" class="form-control" required>
        </div>
        <div>
          <button type="submit" class="btn btn-light mt-1">Login</button>
        </div>
        <a href="register.php">or register</a>
      </fieldset>
    </form>
  </div>
  

</body>

</html>