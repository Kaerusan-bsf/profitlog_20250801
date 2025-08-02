<?php

session_start();
include('functions.php');
check_session_id();


?>

<!DOCTYPE html>
<html lang="ja">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-LN+7fdVzj6u52u30Kp6M/trliBMCMKTyK833zpbD+pXdCLuTusPj697FH4R/5mcr" crossorigin="anonymous">
  <title>Profit_log(input screen)</title>
</head>

<body class="container-sm my-5">
<!-- 送信側の処理
フォームからデータを送信する．action，method，name の漏れやスペルミスがないよう確認しよう．todo_input.php -->
  <form action="create.php" method="POST">
    <fieldset>
      <h1 class="display-6 mb-3">Profit_log(list screen)<?= $_SESSION["username"]?></h1>
      <a href="read.php" class="btn btn-light">list screen</a>
      <div class="col-md-4">
        <label class="form-label">Date</label>
        <input type="date" name="date" class="form-control" required>
      </div>
      <div class="col-md-4">
        <label class="form-label">Feed type</label>
        <input type="text" name="feed_type" class="form-control" required>
      </div>
      <div class="col-md-4">
        <label class="form-label">Feed purchase weight (kg)</label>
        <input type="number" step="0.001" name="feed_purchase_weight" class="form-control" required>
      </div>
      <div class="col-md-4">
        <label class="form-label">Feed purchase price ($)</label>
        <input type="number" step="0.01" name="feed_purchase_price" class="form-control" required>
      </div>
      <div class="col-md-4">
        <label class="form-label">Fish sales weight (kg)</label>
        <input type="number" step="0.001" name="fish_sales_weight" class="form-control">
      </div>
      <div class="col-md-4">
        <label class="form-label">Fish sales price ($)</label>
        <input type="number" step="0.01" name="fish_sales_price" class="form-control">
      </div>
      <div class="col-md-4">
        <label class="form-label">number_of_baby_fish_purchased</label>
        <input type="number" name="number_of_baby_fish_purchased" class="form-control">
      </div>
      <div class="col-md-4">
        <label class="form-label">Baby fish price ($)</label>
        <input type="number" step="0.01" name="baby_fish_price" class="form-control">
      </div>
      <div>
        <button type="submit" class="btn btn-light">submit</button>
      </div>
    </fieldset>
  </form>

</body>

</html>