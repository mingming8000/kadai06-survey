<?php
require_once "funcs.php";
require_once "guides.php";

// 1. URL の ?category=... を見て、どの分野の案内を出すか決める（6分野をこの1ファイルで表示する）
$category = $_GET["category"] ?? "";
if (!in_array($category, CATEGORIES, true)) {   // 無い分野なら一覧に戻す
    header("Location: read.php");
    exit;
}
$guide = GUIDES[$category];
?>
<!DOCTYPE html>
<html lang="ja">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= h($category) ?>の道案内｜社長の法律お困りごと掲示板</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>
    <header>
        <h1><?= h($category) ?>の道案内</h1>
        <p>相談に行く前に、まずここから。</p>
        <nav><a href="index.php">投稿する</a> ｜ <a href="read.php">みんなの投稿を見る</a></nav>
    </header>

    <main>
        <?php if (isset($_GET["done"])): ?>
            <p class="notice">投稿しました。「<?= h($category) ?>」で困ったときの、最初の一歩をまとめています。</p>
        <?php endif; ?>

        <section>
            <h2>1. 最初に確認すること</h2>
            <ul>
                <?php foreach ($guide["checks"] as $item): ?>
                    <li><?= h($item) ?></li>
                <?php endforeach; ?>
            </ul>
        </section>

        <section>
            <h2>2. 手元にそろえるもの</h2>
            <ul>
                <?php foreach ($guide["papers"] as $item): ?>
                    <li><?= h($item) ?></li>
                <?php endforeach; ?>
            </ul>
        </section>

        <section>
            <h2>3. 相談できるところ</h2>
            <?php foreach ($guide["desks"] as $desk): ?>
                <div class="desk">
                    <a href="<?= h($desk["url"]) ?>" target="_blank" rel="noopener"><?= h($desk["name"]) ?></a>
                    <p><?= h($desk["about"]) ?></p>
                    <?php if ($desk["tel"] !== ""): ?>
                        <p>電話：<a href="tel:<?= h($desk["tel"]) ?>"><?= h($desk["tel"]) ?></a></p>
                    <?php endif; ?>
                </div>
            <?php endforeach; ?>
        </section>

        <?php if (count($guide["sources"]) > 0): ?>
            <section>
                <h2>くわしく知る</h2>
                <ul>
                    <?php foreach ($guide["sources"] as $title => $url): ?>
                        <li><a href="<?= h($url) ?>" target="_blank" rel="noopener"><?= h($title) ?></a></li>
                    <?php endforeach; ?>
                </ul>
            </section>
        <?php endif; ?>

        <p><a href="<?= h("read.php?category=" . rawurlencode($category)) ?>">同じ分野の投稿を見る</a></p>
        <p class="note">※ 一般的な情報で、法律相談ではありません（2026年12月22日に確認）。受付時間や料金は変わることがあるので、各ページで確かめてください。</p>

        <section>
            <h2>ほかの分野</h2>
            <p class="links">
                <?php foreach (CATEGORIES as $item): ?>
                    <?php if ($item !== $category): ?>
                        <a href="<?= h("guide.php?category=" . rawurlencode($item)) ?>"><?= h($item) ?></a>
                    <?php endif; ?>
                <?php endforeach; ?>
            </p>
        </section>
    </main>
</body>

</html>
