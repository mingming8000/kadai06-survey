<?php
require_once "funcs.php";

// 1. CSV を1行ずつ読んで、配列 $rows に入れる
$rows = [];
if (file_exists(DATA_FILE)) {                       // まだ1件も無いときはファイルが無い
    $file = fopen(DATA_FILE, "r");
    while (($row = fgetcsv($file, escape: "")) !== false) {     // 読めなくなったら（false）終わり
        if (count($row) < 6) continue;              // 空行や壊れた行は飛ばす
        $rows[] = $row;
    }
    fclose($file);
}
$rows = array_reverse($rows);                       // 新しい回答を上にする

// 2. 集計：件数・急ぎ度の平均・分野ごとの件数
$total = count($rows);
$avgUrgency = $total > 0 ? array_sum(array_column($rows, 4)) / $total : 0;

$byCategory = array_fill_keys(CATEGORIES, 0);
foreach ($rows as $row) {
    if (isset($byCategory[$row[3]])) {
        $byCategory[$row[3]]++;
    }
}
$maxCount = max(1, max($byCategory));               // 棒グラフの長さの基準

// 3. 絞り込み：URL の ?category=...&industry=... に合う投稿だけを $list に入れる（空なら全部）
$category = $_GET["category"] ?? "";
$industry = $_GET["industry"] ?? "";
$list = [];
foreach ($rows as $row) {
    if ($category !== "" && $row[3] !== $category) continue;
    if ($industry !== "" && $row[2] !== $industry) continue;
    $list[] = $row;
}
?>
<!DOCTYPE html>
<html lang="ja">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>みんなの投稿｜社長の法律お困りごと掲示板</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>
    <header>
        <h1>みんなの投稿</h1>
        <nav><a href="index.php">投稿する</a></nav>
    </header>

    <main>
        <section class="summary">
            <div class="stat">
                <span class="label">投稿数</span>
                <span class="value"><?= $total ?> 件</span>
            </div>
            <div class="stat">
                <span class="label">急ぎ度の平均</span>
                <span class="value"><?= number_format($avgUrgency, 1) ?> / 5</span>
            </div>
        </section>

        <section>
            <h2>分野ごとの件数</h2>
            <?php foreach ($byCategory as $name => $count): ?>
                <div class="bar-row">
                    <a class="bar-label" href="<?= h("guide.php?category=" . rawurlencode($name)) ?>"><?= h($name) ?></a>
                    <span class="bar-track"><span class="bar" style="width: <?= round($count / $maxCount * 100) ?>%"></span></span>
                    <span class="bar-count"><?= $count ?></span>
                </div>
            <?php endforeach; ?>
            <p class="note">分野の名前を押すと、道案内のページが開きます。</p>
        </section>

        <section>
            <h2>投稿（<?= count($list) ?> 件）</h2>

            <!-- 絞り込みは、URL に条件が残る GET で送る -->
            <form class="filter" action="read.php" method="get">
                <select name="category" aria-label="分野">
                    <option value="">すべての分野</option>
                    <?php foreach (CATEGORIES as $item): ?>
                        <option value="<?= h($item) ?>" <?= $item === $category ? "selected" : "" ?>><?= h($item) ?></option>
                    <?php endforeach; ?>
                </select>
                <select name="industry" aria-label="業種">
                    <option value="">すべての業種</option>
                    <?php foreach (INDUSTRIES as $item): ?>
                        <option value="<?= h($item) ?>" <?= $item === $industry ? "selected" : "" ?>><?= h($item) ?></option>
                    <?php endforeach; ?>
                </select>
                <button type="submit">絞り込む</button>
            </form>

            <?php if ($total === 0): ?>
                <p>まだ投稿がありません。</p>
            <?php elseif (count($list) === 0): ?>
                <p>条件に合う投稿がありません。</p>
            <?php else: ?>
                <div class="table-wrap">
                    <table>
                        <tr>
                            <th>日時</th>
                            <th>お名前</th>
                            <th>業種</th>
                            <th>分野</th>
                            <th>急ぎ度</th>
                            <th>困っていること</th>
                            <th>道案内</th>
                        </tr>
                        <?php foreach ($list as $row): ?>
                            <tr>
                                <td><?= h($row[0]) ?></td>
                                <td><?= h($row[1]) ?></td>
                                <td><?= h($row[2]) ?></td>
                                <td><?= h($row[3]) ?></td>
                                <td><?= str_repeat("★", (int)$row[4]) ?></td>
                                <td class="memo"><?= nl2br(h($row[5])) ?></td>
                                <td class="go"><a href="<?= h("guide.php?category=" . rawurlencode($row[3])) ?>">見る</a></td>
                            </tr>
                        <?php endforeach; ?>
                    </table>
                </div>
            <?php endif; ?>
        </section>
    </main>
</body>

</html>
