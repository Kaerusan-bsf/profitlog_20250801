<?php
// var_dump($_GET);
// exit();

session_start();
include('functions.php');
check_session_id();

// 入力チェック
if(
    !isset($_GET['id']) || $_GET['id'] === ''
  ){
    exit('データがありません');
  }
  
  // データ受け取り
  // 前回講義の場合と同様．今回は POST で送信しているため $_POST で受け取る．
  $id = $_GET['id'];
  
  // DB 接続
  // DB に接続するコードは決まった形式（PDO）．
  // include('functions.php');
  $pdo = connect_to_db();
  
  
  // SQL作成&実行
  $sql = 'DELETE FROM sales_purchase_table WHERE id=:id';
  
  $stmt = $pdo->prepare($sql);
  $stmt->bindValue(':id', $id, PDO::PARAM_STR);
  
  // SQL実行（実行に失敗すると `sql error ...` が出力される）
  try {
    $status = $stmt->execute();
  } catch (PDOException $e) {
    echo json_encode(["sql error" => "{$e->getMessage()}"]);
    exit();
  }
  
  // SQL 実行時の処理
  // SQL が正常に実行された場合は，データ入力画面に移動することとする．
  header('Location:read.php');
  exit();