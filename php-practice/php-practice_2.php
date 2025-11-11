<?php
// Q1 tic-tac問題
// 1〜100の数をループして条件に沿って出力する

echo "1から100までのカウントを開始します<br>\n";
// 1〜100の数を順番に処理
for ($i = 1; $i <= 100; $i++) {
    // 4と5の両方の倍数（つまり20の倍数）の場合
    if ($i % 4 === 0 && $i % 5 === 0) {
        echo "tic-tac<br>\n";
    } 
    // 4の倍数のみの場合
    elseif ($i % 4 === 0) {
        echo "tic<br>\n";
    } 
    // 5の倍数のみの場合
    elseif ($i % 5 === 0) {
        echo "tac<br>\n";
    } 
    // どちらでもない通常の数字
    else {
        echo $i . "<br>\n";
    }
}

// Q2 多次元連想配列

// 3人分の個人情報を格納した多次元連想配列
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
// Bさん（インデックス1）の電話番号を取り出して出力
echo $personalInfos[1]['name'] . 'の電話番号は' . $personalInfos[1]['tel'] . 'です。<br><br>';

// 問題2
// foreachで全員分のメール・電話番号を出力
foreach ($personalInfos as $index => $person) {
    // $indexは0から始まるので、人間向けに+1して表示
    $num = $index + 1;
    // 各人の情報をフォーマットして出力
    echo "{$num}番目の{$person['name']}のメールアドレスは{$person['mail']}で、電話番号は{$person['tel']}です。<br>\n";
}

// 問題3
// 年齢リストを別配列で用意
$ageList = [25, 30, 18];
// 参照渡し（&）を使って、各人の配列に age を追加
foreach ($personalInfos as $index => &$person) {
    $person['age'] = $ageList[$index];
}
// foreach終了後に参照を解除（安全対策）
unset($person); // 参照を解除

// 配列の最終結果をvar_dumpで確認（ver_dumpはデバック用コマンド）
echo "<br>--- var_dumpで確認 ---<br>\n";
var_dump($personalInfos);


// Q3 オブジェクト-1
// 生徒を表すクラス Student を定義
class Student
{
    // 学籍番号と名前のプロパティを用意(クラスの中で定義される変数)
    public $studentId;
    public $studentName;

    // コンストラクタ：生成時に値を代入
    public function __construct($id, $name)
    {
        $this->studentId = $id;
        $this->studentName = $name;
    }

    // 出席メソッド（後で上書きするための雛形でクラスの中で定義される関数）
    public function attend($subject)
    {
        echo "{$this->studentName}は{$subject}の授業に参加しました。学籍番号：{$this->studentId}";
    }
}

// インスタンス生成
$yamada = new Student(120, '山田');

// プロパティの値を利用して自己紹介を出力
echo "学籍番号{$yamada->studentId}番の生徒は{$yamada->studentName}です。<br>\n";

// Q4 オブジェクト-2
// attendメソッドに引数「科目名」を渡して呼び出す
$yamada->attend('PHP');

// Q5 定義済みクラス
// 問題1：1ヶ月前の日付
// "first day of -1 month" → 現在の日付から1ヶ月前の1日を意味
$oneMonthAgo = new DateTime('first day of -1 month');
// フォーマットを指定して表示（YYYY-MM-DD）
echo $oneMonthAgo->format('Y-m-d') . "<br>\n";

// 問題2：日付の差
// 今日の日付オブジェクトを作成
$today = new DateTime('today');
// 基準となる過去の日付オブジェクトを作成
$past = new DateTime('1992-04-25');
// diff()で日付の差を取得（DateIntervalオブジェクトが返る）
$diff = $today->diff($past);
// 総日数（daysプロパティ）を取り出して出力
echo "あの日から" . $diff->days . "日経過しました。";
?>