<?php

session_start();
include('functions.php');
check_session_id();

$pdo = connect_to_db();


// SQL作成&実行
$sql = 'SELECT * FROM feed_table ORDER BY feed_date DESC';

$stmt = $pdo->prepare($sql);

// SQL 作成&実行
// データ作成処理と同様に SQL を記述して実行する．今回は「ユーザが入力したデータ」を使用しないのでバインド変数は不要
try {
  $status = $stmt->execute();
} catch (PDOException $e) {
  echo json_encode(["sql error" => "{$e->getMessage()}"]);
  exit();
}

// SQL 実行後の処理
// SQL が正常に実行された場合は以下の流れで処理が実行される．
// fetchAll() 関数でデータ自体を取得する．
// 繰り返し処理を用いて，取得したデータから HTML タグを生成する．
// （HTML 内の任意の位置に作成したタグを設置

$result = $stmt->fetchAll(PDO::FETCH_ASSOC);
$elements = "";
// foreach ($result as $record) は 「配列 $result を 1 行ずつ $record へ取り出し、ブロック内の処理を繰り返す」
foreach($result as $record){
  $elements .= "
  <tr>
    <td>{$record["date"]}</td>
    <td>{$record["feed_type"]}</td>
    <td>{$record["feed_purchase_weight"]}</td>
    <td>{$record["feed_purchase_price"]}</td>
    <td>{$record["fish_sales_weight"]}</td>
    <td>{$record["fish_sales_price"]}</td>
    <td>{$record["number_of_baby_fish_purchased"]}</td>
    <td>{$record["baby_fish_price"]}</td>
    <td>
      <a href='edit.php?id={$record["id"]}'>edit</a>
    </td>
    <td>
      <a href='delete.php?id={$record["id"]}'>delete</a>
    </td>
  </tr>
  ";
}

?>

<!DOCTYPE html>
<html lang="ja">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>feed_log(list screen)</title>
</head>

<body>
  <fieldset>
    <legend>feed_log(list screen)<?= $_SESSION["username"]?></legend>
    <a href="feedlog_input.php">input screen</a>
    <a href="feedlog_logout.php">logout</a>
    <table>
      <thead>
        <tr>
          <th>feed_date</th>
          <th>feed_type</th>
          <th>feed_used_kg</th>
          <th>fish_dead_count</th>
          <th>liming_w_exch_drug_use</th>
          <th>observation_notes</th>
        </tr>
        
      </thead>
      <tbody>
        <!-- ここに<tr><td>deadline</td><td>todo</td><tr>の形でデータが入る -->
          <?= $elements ?>
      </tbody>
    </table>
  </fieldset>
</body>

</html>