<?php
// Q1 変数と文字列
$name = '髙野';
echo '私の名前は「' . $name . '」です。<br>';


// Q2 四則演算
$num = 5 * 4;
echo $num . '<br>';
echo $num / 2 . '<br>';

// Q3 日付操作
$date = date('Y年m月d日 H時i分s秒');
echo '現在時刻は、' . $date . 'です。<br>';

// Q4 条件分岐-1 if文
if ($device === 'windows') {
    echo '使用OSは、windowsです。<br>';
} 
else {
    if ($device === 'mac') {
        echo '使用OSは、macです。<br>';
    } 
    else {
        echo 'どちらでもありません。<br>';
    }
}

// Q5 条件分岐-2 三項演算子
$age = 20;
echo ($age < 18) ? '未成年です。<br>' : '成人です。<br>';

// Q6 配列
$kanto = ['東京都', '神奈川県', '栃木県', '千葉県', '埼玉県', '群馬県', '茨城県'];
echo $kanto[2] . 'と' . $kanto[3] . 'は関東地方の都道府県です。<br>';

// Q7 連想配列-1
$capitals = [
    '東京都' => '新宿区',
    '神奈川県' => '横浜市',
    '千葉県' => '千葉市',
    '埼玉県' => 'さいたま市',
    '栃木県' => '宇都宮市',
    '群馬県' => '前橋市',
    '茨城県' => '水戸市',
];

foreach ($capitals as $city) {
    echo $city . '<br>';
}


// Q8 連想配列-2
foreach ($capitals as $pref => $city) {
    if ($pref === '埼玉県') {
        echo $pref . 'の県庁所在地は、' . $city . 'です。<br>';
    }
}

// Q9 連想配列-3
$capitals['愛知県'] = '名古屋市';
$capitals['大阪府'] = '大阪市';

foreach ($capitals as $pref => $city) {
    if ($pref === '愛知県' || $pref === '大阪府') {
        echo $pref . 'は関東地方ではありません。<br>';
    } 
    else {
        echo $pref . 'の県庁所在地は、' . $city . 'です。<br>';
    }
}

// Q10 関数-1
function hello(string $name): string
{
    return $name . 'さん、こんにちは。';
}

echo hello('金谷') . '<br>';
echo hello('安藤') . '<br>';

// Q11 関数-2
function calcTaxInPrice(int $price): int
{
    return (int) ($price * 1.1);
}

$price = 1000;
$taxInPrice = calcTaxInPrice($price);
echo $price . '円の商品の税込価格は' . $taxInPrice . '円です。<br>';

// Q12 関数とif文
function distinguishNum(int $num): string
{
    if ($num % 2 === 0) {
        return $num . 'は偶数です。';
    } 
    else {
        return $num . 'は奇数です。';
    }
}

echo distinguishNum(11) . '<br>';
echo distinguishNum(24) . '<br>';

// Q13 関数とswitch文
function evaluateGrade(string $grade): string
{
    switch ($grade) {
        case 'A':
        case 'B':
            return '合格です。';
        case 'C':
            return '合格ですが追加課題があります。';
        case 'D':
            return '不合格です。';
        default:
            return '判定不明です。講師に問い合わせてください。';
    }
}

echo evaluateGrade('A') . '<br>';
echo evaluateGrade('Z') . '<br>';

?>