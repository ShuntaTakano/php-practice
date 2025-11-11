<?php
//ーーーーー問題1ーーーーー
//クラス定義
class Pokemon{
    
  //プロパティ定義
    public $name;// ポケモン名
    public $element;// 属性（タイプ）
    //コンストラクタ定義
    public function __construct($monster,$category){
        $this->name = $monster;    // 引数の$monsterをプロパティ$nameに代入
        $this->element = $category;// 引数の$categoryをプロパティ$elementに代入
    }
    //メソッド定義
    public function attack($skill){
        echo "いけ、{$this->element}ポケモン{$this->name}!!{$skill}だ!!";
    }
}

//インスタンス化（クラスを実体化する オブジェクト型のPokemoインスタンス）
$character = new Pokemon("ピカチュウ","ネズミ");
/*
object(Pokemon)#1 (2) {
["name"]=>
string(15) "ピカチュウ"
["element"]=>
string(9) "ネズミ"
}*/

//メソッド呼び出し
$character->attack("10万ボルト");



//ーーーーー問題2ーーーーー
class Employee{
    public $employeeId;
    public $employeeName;
    
    public function __construct($id,$name){
        $this->employeeId = $id;
        $this->employeeName = $name;
    }
    
    public function checkIn(){
        echo "{$this->employeeName}が出勤しました。社員ID：{$this->employeeId}";
    }
}

$employee = new Employee(1,"山田太郎");
/*
object(Employee)#1 (2) {
["employeeId"]=>
int(1)
["employeeName"]=>
string(12) "山田太郎"
}
*/

$employee->checkIn();
?>
