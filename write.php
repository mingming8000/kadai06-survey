<?php
require_once "funcs.php";

// write.php を直接開いたとき（POST でないとき）は入力画面に戻す
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: index.php");
    exit;
}

// 1. 受け取る（index.php の name 属性と同じ名前）。無いときは空文字にする
$name     = trim($_POST["name"] ?? "");
$industry = $_POST["industry"] ?? "";
$category = $_POST["category"] ?? "";
$urgency  = (int)($_POST["urgency"] ?? 0);
$memo     = trim($_POST["memo"] ?? "");

// 2. 中身のチェック（ブラウザ側の required はすり抜けられるので、サーバー側でも確かめる）
$ok = $name !== ""
    && in_array($industry, INDUSTRIES, true)
    && in_array($category, CATEGORIES, true)
    && $urgency >= 1 && $urgency <= 5
    && $memo !== "";
if (!$ok) {
    header("Location: index.php?error=1");
    exit;
}

// 3. 1行分の配列を作る（列の順番：日時,名前,業種,分野,急ぎ度,内容）
$row = [date("Y-m-d H:i:s"), $name, $industry, $category, $urgency, $memo];

// 4. data/data.csv に追記する
//    fputcsv は、内容にカンマや改行が入っていても "..." で囲んで1件として書いてくれる
//    （explode(",") だと、メモにカンマがあると列がずれる）
$file = fopen(DATA_FILE, "a");
if ($file === false) {   // data フォルダに書き込む権限が無いときなど
    header("Location: index.php?save_error=1");
    exit;
}
flock($file, LOCK_EX);   // 同時に送信されても行が混ざらないように鍵をかける
fputcsv($file, $row, escape: "");   // escape: "" は PHP 8.4 以降の警告を出さないため
flock($file, LOCK_UN);
fclose($file);

// 5. 選んだ分野の案内ページへ移る（リロードで二重送信にならないように、リダイレクトしてから表示する）
header("Location: guide.php?done=1&category=" . rawurlencode($category));
exit;
