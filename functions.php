<?php

function connect_to_db()
{
    $dbn = 'mysql:dbname=profit_log;charset=utf8mb4;port=3306;host=localhost';
    $user = 'root';
    $pwd = '';

    try {
    $pdo = new PDO($dbn, $user, $pwd);
    return $pdo;
    } catch (PDOException $e) {
    echo json_encode(["db error" => "{$e->getMessage()}"]);
    exit();
    }
}

function check_session_id()
{
  if (
    !isset($_SESSION["session_id"]) ||
    $_SESSION["session_id"] !== session_id() ||
    !isset($_SESSION['user_id'])
    ) {
    header('Location:login.php');
    exit();
  } else {
    session_regenerate_id(true);
    $_SESSION["session_id"] = session_id();
  }
}