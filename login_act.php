<?php

// var_dump($_POST);
// exit();

// id受け取り
$username = $_POST['username'];
$password = $_POST['password'];

// DB接続
include('functions.php');
$pdo = connect_to_db();

// SQL作成&実行
$sql = 'SELECT * FROM users_table WHERE username=:username AND password=:password AND deleted_at IS NULL';

$stmt = $pdo->prepare($sql);
$stmt->bindValue(':username', $username, PDO::PARAM_STR);
$stmt->bindValue(':password', $password, PDO::PARAM_STR);

try {
  $status = $stmt->execute();
} catch (PDOException $e) {
  echo json_encode(["sql error" => "{$e->getMessage()}"]);
  exit();
}


$user = $stmt->fetch(PDO::FETCH_ASSOC);
// var_dump($user);
// exit();

if (!$user) {
    // ログイン失敗
    echo "<p>Your login information is incorrect</p>";
    echo "<a href=login.php>Login</a>";
  } else {
    // ログイン成功
    session_start();
    $_SESSION["session_id"] = session_id();
    $_SESSION['user_id']    = $user['id']; 
    $_SESSION["username"] = $user["username"];
    $_SESSION['is_admin']   = $user['is_admin'];   // ★追加（0:一般, 1:管理者）

    header("Location:read.php");
    exit();

  }




