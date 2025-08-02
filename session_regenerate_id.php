<?php
// sessionをスタートしてidを再生成しよう．
// 旧idと新idを表示しよう．


// セッションの開始
session_start();
$session_id = session_id();

var_dump($session_id);

// 再生成
// true を設定することで古い id を無効にすることができる．
session_regenerate_id(true);
$new_session_id = session_id();

var_dump($new_session_id);
exit();
