<?php
// どのページでも使う共通の設定と関数

// 日本時間にする（XAMPP の初期設定は Europe/Berlin なので、そのままだと時刻がずれる）
date_default_timezone_set("Asia/Tokyo");

// 保存先の CSV ファイル
const DATA_FILE = __DIR__ . "/data/data.csv";

// 選択肢（index.php のフォームと read.php の集計で同じものを使う）
const INDUSTRIES = ["製造業", "建設業", "卸売・小売業", "飲食・サービス業", "IT・情報通信", "その他"];
const CATEGORIES = ["契約書のチェック", "労務・雇用", "売掛金の回収", "知的財産（商標・著作権）", "事業承継・M&A", "その他"];

// XSS 対策：画面に出す文字は必ずこれを通す（2022年のメモにもあった h 関数）
function h($str)
{
    return htmlspecialchars($str, ENT_QUOTES, "UTF-8");
}
