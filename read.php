<?php

// 処理の流れは以下の通り．
// 1.表示ファイル（todo_read.php）へアクセス時，DB 接続する．
// 2.データ参照用 SQL 作成 → 実行．
// 3.取得したデータを HTML に埋め込んで画面を表示．
// ※必要に応じて，並び替えやフィルタリングを実施してみよう．


// DB 接続
// DB に接続するコードは決まった形式（PDO）．

// // 各種項目設定
// $dbn ='mysql:dbname=feed_log;charset=utf8mb4;port=3306;host=localhost';
// $user = 'root';
// $pwd = '';

// // DB接続
// try {
//   $pdo = new PDO($dbn, $user, $pwd);
// } catch (PDOException $e) {
//   echo json_encode(["db error" => "{$e->getMessage()}"]);
//   exit();
// }

session_start();
include('functions.php');
check_session_id();

$pdo = connect_to_db();


// SQL作成&実行
if (!empty($_SESSION['is_admin'])) {
  // 管理者：全レコード
  $sql  = 'SELECT * FROM sales_purchase_table ORDER BY date ASC';

  try {
      $stmt = $pdo->query($sql);            // ★ すでに実行済み
  } catch (PDOException $e) {
      echo json_encode(['sql error' => $e->getMessage()]);
      exit();
  }

} else {
  // 一般ユーザー：自分のレコードのみ
  $sql  = 'SELECT *
           FROM   sales_purchase_table
           WHERE  user_id = :user_id
           ORDER  BY date ASC';
  $stmt = $pdo->prepare($sql);
  $stmt->bindValue(':user_id', $_SESSION['user_id'], PDO::PARAM_INT);

  try {
      $stmt->execute();                     // ★ 自分で実行
  } catch (PDOException $e) {
      echo json_encode(['sql error' => $e->getMessage()]);
      exit();
  }
}

// SQL 実行後の処理
// SQL が正常に実行された場合は以下の流れで処理が実行される．
// fetchAll() 関数でデータ自体を取得する．
// 繰り返し処理を用いて，取得したデータから HTML タグを生成する．
// （HTML 内の任意の位置に作成したタグを設置

$result = $stmt->fetchAll(PDO::FETCH_ASSOC);

$labels        = [];   // 日付ラベル（JS用）
$profitSeries  = [];   // 利益（JS用）
$totalProfit   = 0;    // 累計


$elements = "";
// foreach ($result as $record) は 「配列 $result を 1 行ずつ $record へ取り出し、ブロック内の処理を繰り返す」
foreach($result as $record){
  $profit = $record['fish_sales_price']
            - $record['feed_purchase_price']
            - $record['baby_fish_price'];

  $totalProfit += $profit;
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
    <td><strong>".number_format($profit, 2)."</strong></td>
    <td>
      <a href='edit.php?id={$record["id"]}' class='badge text-bg-secondary'>edit</a>
    </td>
    <td>
      <a href='delete.php?id={$record["id"]}' class='badge text-bg-secondary'>delete</a>
    </td>
  </tr>
  ";

  /* --- グラフ用データを配列へ --- */
  $labels[]       = $record['date'];
  $profitSeries[] = $profit;
}
//累積配列を作る
$cumulative = [];
$running    = 0;
foreach ($profitSeries as $p) {
    $running      += $p;     // 前回までの累計 + 当日利益
    $cumulative[]  = $running;
}


$combined = array_merge($profitSeries, $cumulative);
$minVal   = min($combined);   // 例: -450
$maxVal   = max($combined);   // 例: 150

?>

<!DOCTYPE html>
<html lang="ja">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Profit_log(list screen)</title>
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-LN+7fdVzj6u52u30Kp6M/trliBMCMKTyK833zpbD+pXdCLuTusPj697FH4R/5mcr" crossorigin="anonymous">

<body>
  <div class="container-lg my-4">
    <fieldset>
      <h1 class="display-6 mb-3">Profit_log(list screen)<?= $_SESSION["username"]?></h1>
      <a href="input.php" class="btn btn-light">input screen</a>
      <a href="logout.php" class="btn btn-light">logout</a>
      <table class="table table-striped" >
        <thead>
          <tr>
            <th>date</th>
            <th>feed_type</th>
            <th>feed_purchase_weight(kg)</th>
            <th>feed_purchase_price($)</th>
            <th>fish_sales_weight(kg)</th>
            <th>fish_sales_price($)</th>
            <th>number_of_baby_fish_purchased(head)</th>
            <th>baby_fish_price($)</th>
          </tr>
          
        </thead>
        <tbody>
          <!-- ここに<tr><td>deadline</td><td>todo</td><tr>の形でデータが入る -->
            <?= $elements ?>
        </tbody>
        <tfoot>
          <tr>
            <!-- colspan は列数に合わせて調整 -->
            <td colspan="8" style="text-align:right;"><strong>Total Profit</strong></td>
            <td><strong><?= number_format($totalProfit,2) ?></strong></td>
            <td></td><td></td>
          </tr>
        </tfoot>
      </table>
      <!-- ★ グラフ表示領域 -->
      <h1 class="display-6 mb-3">Daily Profit Chart</h1>
      <canvas id="profitChart" height="140"></canvas>
    </fieldset>
    <script>
      const labels = <?= json_encode($labels) ?>;
      const data   = <?= json_encode($profitSeries) ?>;
      const cumulative  = <?= json_encode($cumulative) ?>;
      const minY        = <?= $minVal ?>;   // ★ 受け渡し
      const maxY        = <?= $maxVal ?>;   // ★ 受け渡し

      new Chart(document.getElementById('profitChart'), {
        type: 'bar',
        data: {
          labels: labels,
          datasets: [
            //単日バー
            {
            label: 'Profit ($)',
            data: data,
            backgroundColor: ctx => ctx.raw < 0 ? 'rgba(220,53,69,0.7)' // 赤
                                                : 'rgba(25,135,84,0.7)' // 緑
            },
            //累積ライン
            {
            type: 'line',
            label: 'Cumulative ($)',
            data: cumulative,
            yAxisID: 'y2',              // 右側軸に分離
            borderWidth: 2,
            borderColor: 'rgba(13,110,253,0.8)',
            tension: 0.25,
            pointRadius: 3
            }
          ]
        },
        options:{
        scales:{
          y : { min:minY, max:maxY, title:{display:true,text:'Daily'} },
          y2: { min:minY, max:maxY, position:'right',
                grid:{drawOnChartArea:false},
                title:{display:true,text:'Cumulative'} }
        },
        plugins:{ legend:{position:'bottom'} }
        }
      });
    </script>
  </div>
</body>
</html>