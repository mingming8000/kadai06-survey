<?php
// 分野ごとの案内文（guide.php が読む）
// キーは funcs.php の CATEGORIES と同じ文字にする。文を直したいときはこのファイルだけ直せばよい
// 内容は 2026/12/22 に、sources に書いた公的機関のページや資料で確認

// 相談先は複数の分野で使い回すので、先に1回だけ書いておく
const DESK_HIMAWARI = [
    "name" => "ひまわりほっとダイヤル（日本弁護士連合会）",
    "about" => "中小企業向けの弁護士の面談予約。初回30分は無料（一部の地域は有料）。",
    "tel" => "0570-001-240",
    "url" => "https://www.nichibenren.or.jp/ja/sme/index.html",
];
const DESK_KAKEKOMI = [
    "name" => "取引かけこみ寺（全国中小企業振興機関協会）",
    "about" => "代金の未払い・減額・買いたたきなど、取引のトラブルの相談。無料で、匿名でもよい。",
    "tel" => "0120-418-618",
    "url" => "https://www.zenkyo.or.jp/kakekomi/",
];
const DESK_YOROZU = [
    "name" => "よろず支援拠点（中小機構）",
    "about" => "経営の相談全般。何度でも無料。どこに聞けばよいか分からないときに。",
    "tel" => "",
    "url" => "https://yorozu.smrj.go.jp/",
];

const GUIDES = [
    "契約書のチェック" => [
        "checks" => [
            "何を・いつまでに・いくらで行うかが、はっきり書かれているか",
            "支払日と支払い方法が書かれているか",
            "途中でやめるときの条件と、損害賠償の範囲が、一方だけに不利でないか",
            "契約の期間と、自動で更新されるかどうか",
        ],
        "papers" => ["契約書（案の段階のものも）", "見積書・注文書", "相手とのメールなどのやり取り"],
        "desks" => [DESK_HIMAWARI, DESK_KAKEKOMI],
        "sources" => [],
    ],
    "労務・雇用" => [
        "checks" => [
            "採用のとき、賃金・労働時間・契約期間などの条件を書面などで渡しているか（口頭だけでは足りない）",
            "期間の定めがある契約では、更新のたびに条件を示しているか",
            "トラブルになっている場合、いつ・誰が・何を言ったかの記録があるか",
        ],
        "papers" => ["労働条件通知書・雇用契約書", "就業規則", "勤怠の記録と給与明細"],
        "desks" => [
            [
                "name" => "総合労働相談コーナー（厚生労働省）",
                "about" => "解雇・賃金・パワハラなど労働問題の相談。会社側からも相談できる。無料・予約不要。",
                "tel" => "",
                "url" => "https://www.mhlw.go.jp/general/seido/chihou/kaiketu/soudan.html",
            ],
            DESK_HIMAWARI,
        ],
        "sources" => [
            "採用時の労働条件の明示（宮城労働局）" => "https://jsite.mhlw.go.jp/miyagi-roudoukyoku/2/225/22520.html",
        ],
    ],
    "売掛金の回収" => [
        "checks" => [
            "支払期日はいつで、何日過ぎているか（お金を請求する権利は、原則5年で時効になる）",
            "相手は金額を認めているか、それとも争っているか",
            "請求した日と、相手の返事の記録が残っているか",
            "裁判所の手続きも選べる：書類だけで進む「支払督促」、60万円以下なら原則1回の審理で終わる「少額訴訟」",
        ],
        "papers" => ["契約書・注文書", "納品書・受領書", "請求書", "催促したメールや手紙"],
        "desks" => [DESK_KAKEKOMI, DESK_HIMAWARI],
        "sources" => [
            "支払督促（裁判所）" => "https://www.courts.go.jp/saiban/syurui/syurui_minzi/minzi_25_22/index.html",
            "少額訴訟（裁判所）" => "https://www.courts.go.jp/saiban/syurui/syurui_minzi/minzi_25_02/index.html",
            "消滅時効の見直し（法務省・PDF）" => "https://www.moj.go.jp/content/001255623.pdf",
        ],
    ],
    "知的財産（商標・著作権）" => [
        "checks" => [
            "使っている社名・商品名は、商標登録してあるか（商標は、原則として先に出願した人が登録を受けられる）",
            "同じような名前を、他社が先に登録していないか（J-PlatPat で調べられる）",
            "ロゴ・写真・文章を外注したとき、著作権をどちらが持つか決めてあるか（著作権は登録しなくても、作った時点で発生する）",
        ],
        "papers" => ["名前やロゴを使い始めた時期が分かるもの", "制作を頼んだときの契約書・メール", "まねされた（した）と思うものの写真や画面"],
        "desks" => [
            [
                "name" => "INPIT 知財総合支援窓口",
                "about" => "中小企業などの知的財産の相談。無料。各都道府県に窓口がある。",
                "tel" => "0570-082100",
                "url" => "https://chizai-portal.inpit.go.jp/",
            ],
            DESK_HIMAWARI,
        ],
        "sources" => [
            "商標制度の概要（特許庁）" => "https://www.jpo.go.jp/system/trademark/gaiyo/seidogaiyo/chizai08.html",
            "知的財産権について（文化庁）" => "https://www.bunka.go.jp/seisaku/chosakuken/seidokaisetsu/chitekizaisanken.html",
            "J-PlatPat（商標などの検索）" => "https://www.j-platpat.inpit.go.jp/",
        ],
    ],
    "事業承継・M&A" => [
        "checks" => [
            "誰に継いでもらうか：親族・社員・社外の人や会社",
            "自社の株を、誰が何株持っているか",
            "M&A の仲介会社と契約する前に、手数料・契約の期間・途中でやめる条件の説明を受けたか",
            "準備は早めに。中小企業庁は、60歳を超えたら速やかに相談するようすすめている",
        ],
        "papers" => ["株主名簿", "定款", "直近3年分の決算書", "仲介会社の契約書（案）"],
        "desks" => [
            [
                "name" => "事業承継・引継ぎ支援センター（中小機構）",
                "about" => "国が設置する公的な相談窓口。親族への承継も、社外への引継ぎも相談できる。",
                "tel" => "",
                "url" => "https://shoukei.smrj.go.jp/",
            ],
            DESK_HIMAWARI,
        ],
        "sources" => [
            "事業承継ガイドライン（中小企業庁・PDF）" => "https://www.chusho.meti.go.jp/zaimu/shoukei/download/shoukei_guideline.pdf",
            "中小M&Aガイドライン（中小企業庁・PDF）" => "https://www.chusho.meti.go.jp/zaimu/shoukei/download/m_and_a_guideline.pdf",
        ],
    ],
    "その他" => [
        "checks" => [
            "いつ・誰と・何があったかを、日付の順に書き出す",
            "いちばん困っていることと、どうなれば解決かを、1文ずつ書く",
            "返事や支払いの期限があるか",
        ],
        "papers" => ["関係する契約書・請求書", "相手とのメールや手紙", "届いた書類（封筒も）"],
        "desks" => [DESK_YOROZU, DESK_HIMAWARI],
        "sources" => [],
    ],
];
