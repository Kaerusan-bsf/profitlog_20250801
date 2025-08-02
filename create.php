<?php

// POSTデータ確認
// var_dump($_POST);
// exit();

// 受信側の処理
// データ受け取り側では以下の処理を実装する．

// 1.必須項目の入力チェック
// 2.データの受け取り
// 3.DB 接続
// 4.SQL 作成&実行
// 5.SQL 実行後の処理（画面の移動）

// 入力チェック
// DB にデータを格納する場合，基本的にデータの欠損は許されない（データなしを許可する設定もある）．
// そのため，以下の条件に合致する場合は以降の処理を中止してエラー画面を表示する．
// 必須項目（todo と deadline）のデータが送信されていない．
// 必須項目（todo と deadline）が空で送信されている．

// todoが設定されていない
// todoが空文字
// deadlineが設定されていない
// deadlineが空文字

session_start();
include('functions.php');
check_session_id();


// 入力チェック
if(
  !isset($_POST['date']) || $_POST['date'] === '' ||
  !isset($_POST['feed_type']) || $_POST['feed_type'] === '' ||
  !isset($_POST['feed_purchase_weight']) || $_POST['feed_purchase_weight'] === '' ||
  !isset($_POST['feed_purchase_price']) || $_POST['feed_purchase_price'] === '' ||
  !isset($_POST['fish_sales_weight']) || $_POST['fish_sales_weight'] === '' ||
  !isset($_POST['fish_sales_price']) || $_POST['fish_sales_price'] === '' ||
  !isset($_POST['number_of_baby_fish_purchased']) || $_POST['number_of_baby_fish_purchased'] === '' ||
  !isset($_POST['baby_fish_price']) || $_POST['baby_fish_price'] === ''
){
  exit('データがありません');
}

// データ受け取り
// 前回講義の場合と同様．今回は POST で送信しているため $_POST で受け取る．
$user_id = $_SESSION['user_id']; 
$date = $_POST['date'];
$feed_type = $_POST['feed_type'];
$feed_purchase_weight = $_POST['feed_purchase_weight'];
$feed_purchase_price = $_POST['feed_purchase_price'];
$fish_sales_weight = $_POST['fish_sales_weight'];
$fish_sales_price = $_POST['fish_sales_price'];
$number_of_baby_fish_purchased = $_POST['number_of_baby_fish_purchased'];
$baby_fish_price = $_POST['baby_fish_price'];


// DB 接続
// DB に接続するコードは決まった形式（PDO）．
// include('functions.php');
$pdo = connect_to_db();

// SQL 作成&実行
// SQL（今回は INSERT 文）を実行する場合も手順が決まっている．

// 1.SQL 文の記述．
// 2.バインド変数の設定．
// 3.SQL 実行．
// 4.（SQL 実行に失敗した場合はエラーメッセージを出力する）

// SQL作成&実行
$sql = 'INSERT INTO sales_purchase_table (user_id, date, feed_type, feed_purchase_weight, feed_purchase_price, fish_sales_weight, fish_sales_price, number_of_baby_fish_purchased, baby_fish_price, created_at, updated_at) VALUES (:user_id, :date, :feed_type, :feed_purchase_weight, :feed_purchase_price, :fish_sales_weight, :fish_sales_price, :number_of_baby_fish_purchased, :baby_fish_price, now(), now())';

$stmt = $pdo->prepare($sql);
$stmt->bindValue(':user_id', $user_id, PDO::PARAM_STR);
$stmt->bindValue(':date', $date, PDO::PARAM_STR);
$stmt->bindValue(':feed_type', $feed_type, PDO::PARAM_STR);
$stmt->bindValue(':feed_purchase_weight', $feed_purchase_weight, PDO::PARAM_STR);
$stmt->bindValue(':feed_purchase_price', $feed_purchase_price, PDO::PARAM_STR);
$stmt->bindValue(':fish_sales_weight', $fish_sales_weight, PDO::PARAM_STR);
$stmt->bindValue(':fish_sales_price', $fish_sales_price, PDO::PARAM_STR);
$stmt->bindValue(':number_of_baby_fish_purchased', $number_of_baby_fish_purchased, PDO::PARAM_STR);
$stmt->bindValue(':baby_fish_price', $baby_fish_price, PDO::PARAM_STR);


// SQL実行（実行に失敗すると `sql error ...` が出力される）
try {
  $status = $stmt->execute();
} catch (PDOException $e) {
  echo json_encode(["sql error" => "{$e->getMessage()}"]);
  exit();
}

// SQL 実行時の処理
// SQL が正常に実行された場合は，データ入力画面に移動することとする．
header('Location:input.php');
exit();