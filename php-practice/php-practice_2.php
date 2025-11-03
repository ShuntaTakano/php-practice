<?php
// Q1 tic-tac問題
// 1〜100の数をループして条件に沿って出力する

echo "1から100までのカウントを開始します<br>\n";

for ($i = 1; $i <= 100; $i++) {
    if ($i % 4 === 0 && $i % 5 === 0) {
        echo "tic-tac<br>\n";
    } 
    elseif ($i % 4 === 0) {
        echo "tic<br>\n";
    } 
    elseif ($i % 5 === 0) {
        echo "tac<br>\n";
    } 
    else {
        echo $i . "<br>\n";
    }
}

// Q2 多次元連想配列
$personalInfos = [
    [
        'name' => 'Aさん',
        'mail' => 'aaa@mail.com',
        'tel'  => '09011112222'
    ],
    [
        'name' => 'Bさん',
        'mail' => 'bbb@mail.com',
        'tel'  => '08033334444'
    ],
    [
        'name' => 'Cさん',
        'mail' => 'ccc@mail.com',
        'tel'  => '09055556666'
    ],
];

// 問題1
echo $personalInfos[1]['name'] . 'の電話番号は' . $personalInfos[1]['tel'] . 'です。<br><br>';

// 問題2
foreach ($personalInfos as $index => $person) {
    $num = $index + 1;
    echo "{$num}番目の{$person['name']}のメールアドレスは{$person['mail']}で、電話番号は{$person['tel']}です。<br>\n";
}

// 問題3
$ageList = [25, 30, 18];
foreach ($personalInfos as $index => &$person) {
    $person['age'] = $ageList[$index];
}
unset($person); // 参照を解除

echo "<br>--- var_dumpで確認 ---<br>\n";
var_dump($personalInfos);


// Q3 オブジェクト-1
class Student
{
    public $studentId;
    public $studentName;

    public function __construct($id, $name)
    {
        $this->studentId = $id;
        $this->studentName = $name;
    }

    public function attend($subject)
    {
        echo "{$this->studentName}は{$subject}の授業に参加しました。学籍番号：{$this->studentId}";
    }
}

// インスタンス生成
$yamada = new Student(120, '山田');

// 表示
echo "学籍番号{$yamada->studentId}番の生徒は{$yamada->studentName}です。<br>\n";

// Q4 オブジェクト-2
$yamada->attend('PHP');

// Q5 定義済みクラス
// 問題1：1ヶ月前の日付
$oneMonthAgo = new DateTime('first day of -1 month');
echo $oneMonthAgo->format('Y-m-d') . "<br>\n";

// 問題2：日付の差
$today = new DateTime('today');
$past = new DateTime('1992-04-25');
$diff = $today->diff($past);
echo "あの日から" . $diff->days . "日経過しました。";
?>