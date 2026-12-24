<?php require_once "funcs.php"; ?>
<!DOCTYPE html>
<html lang="ja">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>社長の法律お困りごと掲示板</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>
    <header>
        <h1>社長の法律お困りごと掲示板</h1>
        <p>中小企業の経営者の方へ。「法律がらみの困りごと」を投稿すると、最初に確認することと相談先を案内します。</p>
        <nav><a href="read.php">みんなの投稿を見る</a></nav>
    </header>

    <main>
        <?php if (isset($_GET["error"])): ?>
            <p class="error">入力内容に不足か誤りがあります。もう一度入力してください。</p>
        <?php endif; ?>
        <?php if (isset($_GET["save_error"])): ?>
            <p class="error">保存できませんでした。時間をおいて、もう一度お試しください。</p>
        <?php endif; ?>

        <p class="caution">投稿は誰でも読めます。会社名・相手の名前・連絡先は書かないでください。</p>

        <!-- 入力した内容を write.php に POST で送る。受け取り側は name 属性で受け取る -->
        <form action="write.php" method="post">
            <label>お名前（ニックネームで）
                <input type="text" name="name" required maxlength="50">
            </label>

            <label>業種
                <select name="industry" required>
                    <option value="">選んでください</option>
                    <?php foreach (INDUSTRIES as $item): ?>
                        <option value="<?= h($item) ?>"><?= h($item) ?></option>
                    <?php endforeach; ?>
                </select>
            </label>

            <label>いちばん困っている分野
                <select name="category" required>
                    <option value="">選んでください</option>
                    <?php foreach (CATEGORIES as $item): ?>
                        <option value="<?= h($item) ?>"><?= h($item) ?></option>
                    <?php endforeach; ?>
                </select>
            </label>

            <fieldset>
                <legend>急ぎ度（1：いつか → 5：今すぐ）</legend>
                <?php for ($i = 1; $i <= 5; $i++): ?>
                    <label class="inline">
                        <input type="radio" name="urgency" value="<?= $i ?>" <?= $i === 3 ? "checked" : "" ?>> <?= $i ?>
                    </label>
                <?php endfor; ?>
            </fieldset>

            <label>困っていること（具体的に）
                <textarea name="memo" rows="5" maxlength="1000" required></textarea>
            </label>

            <button type="submit">投稿して道案内を見る</button>
        </form>
    </main>
</body>

</html>
