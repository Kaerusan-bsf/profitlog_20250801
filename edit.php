<?php

session_start();
include('functions.php');
check_session_id();

// id受け取り
$id = $_GET['id'];

// DB接続
// include('functions.php');
$pdo = connect_to_db();

// SQL作成&実行
$sql = 'SELECT * FROM sales_purchase_table WHERE id=:id';

$stmt = $pdo->prepare($sql);
$stmt->bindValue(':id', $id, PDO::PARAM_STR);

try {
  $status = $stmt->execute();
} catch (PDOException $e) {
  echo json_encode(["sql error" => "{$e->getMessage()}"]);
  exit();
}


$result = $stmt->fetch(PDO::FETCH_ASSOC);
// echo '<pre>';
// var_dump($result);
// echo '</pre>';
// exit();

?>

<!DOCTYPE html>
<html lang="ja">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Profit_log(input screen)</title>
</head>

<body>
<!-- 送信側の処理
フォームからデータを送信する．action，method，name の漏れやスペルミスがないよう確認しよう．todo_input.php -->
  <form action="update.php" method="POST">
    <fieldset>
      <legend>Profit_log(input screen)</legend>
      <a href="read.php">list screen</a>
      <div>
        date: <input type="date" name="date" lang="en" value="<?= $result['date']?>">
      </div>
      <div>
        feed_type: <input type="text" name="feed_type" value="<?= $result['feed_type']?>">
      </div>
      <div>
        feed_purchase_weight: <input type="text" name="feed_purchase_weight" value="<?= $result['feed_purchase_weight']?>">
      </div>
      <div>
        feed_purchase_price($): <input type="number" name="feed_purchase_price" value="<?= $result['feed_purchase_price']?>">
      </div>
      <div>
        fish_sales_weight: <input type="number" name="fish_sales_weight" min="0" value="<?= $result['fish_sales_weight']?>">
      </div>
      <div>
        fish_sales_price: <input type="text" name="fish_sales_price" value="<?= $result['fish_sales_price']?>">
      </div>
      <div>
        number_of_baby_fish_purchased: <input type="text" name="number_of_baby_fish_purchased" value="<?= $result['number_of_baby_fish_purchased']?>">
      </div>
      <div>
        baby_fish_price: <input type="text" name="baby_fish_price" value="<?= $result['baby_fish_price']?>">
      </div>
      <div>
        <input type="hidden" name="id" value="<?= $result['id']?>">
      </div>
      <div>
        <button>submit</button>
      </div>
    </fieldset>
  </form>

</body>

</html>