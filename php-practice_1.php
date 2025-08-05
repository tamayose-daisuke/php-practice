<?php
// Q1 変数と文字列

$name = '玉代勢';
echo "私の名前は「". $name. "」です。";

// Q2 四則演算

$num = 5 * 4;
echo $num;
echo "\n";
echo $num/2;

// Q3 日付操作
echo date('現在時刻は、Y年m月d日 H時i分s秒 です。');

// Q4 条件分岐-1 if文

$device = 'mac';
  if('windows' === $device || 'mac'  === $device){
    echo "使用OSは、".$device."です。";
  } else{
  echo "どちらでもありません。";
  }

// Q5 条件分岐-2 三項演算子

$age = 18;
$message = ($age >= 18) ? '成人です。':'未成年です。';
echo $message;

// Q6 配列
$arr = ['東京都', '神奈川県', '栃木県', '千葉県', '埼玉県', '茨城県', '群馬県'];
$ken1 = $arr[2];
$ken2 = $arr[3];
echo "{$ken1}と{$ken2}は関東地方の都道府県です。";

// Q7 連想配列-1
$kanto = ['東京都' => '新宿区', '神奈川県' => '横浜市', '千葉県' => '千葉市', '埼玉県' => 'さいたま市', '栃木県' => '宇都宮市', '群馬県' => '前橋市', '茨城県' => '水戸市'];
$values = array_values($kanto);
foreach ($values as $kentyou) {
    echo $kentyou . "\n";
}

// Q8 連想配列-2

foreach ($kanto as $key => $values) {
    if ($key === "埼玉県" || $values === "さいたま市") {
        echo "{$key}の県庁所在地は、{$values}です。";
    }
}

// Q9 連想配列-3

$kanto = ['東京都' => '新宿区', '神奈川県' => '横浜市', '千葉県' => '千葉市', '埼玉県' => 'さいたま市', '栃木県' => '宇都宮市', '群馬県' => '前橋市', '茨城県' => '水戸市'];
$kanto['愛知県'] = '名古屋市';
$kanto['大阪府'] = '大阪市';
$values = array_values($kanto);

foreach ($kanto as $key => $values) {
    if ($key === "東京都" || $key === "埼玉県" || $key === "神奈川県" || $key === "千葉県" || $key === "埼玉県" || $key === "栃木県" || $key === "群馬県" || $key === "茨城県") {
        echo "{$key}の県庁所在地は、{$values}です。\n";
    } else{
        echo "{$key}は関東地方ではありません。\n";
    }
}

// Q10 関数-1

function hello($name) {
    echo "{$name}さん、こんにちは。\n";
}
hello('金谷');
hello('安藤');

// Q11 関数-2

function calcTaxInPrice($price) {
    return $price * 1.1;
}
$price = 1000;
$taxInPrice = calcTaxInPrice($price);
echo "{$price}の商品の税込価格は{$taxInPrice}です。";

// Q12 関数とif文

function distinguishNum($num) {
    if($num % 2 == 1) {
        echo "{$num}は奇数です。\n";
        return; 
    } else{
        echo "{$num}は偶数です。\n";
        return;
    }
}
distinguishNum(11);
distinguishNum(24);

// Q13 関数とswitch文

function evaluateGrade($Grade) {
     
    switch ($Grade) {
        case 'A':
        case 'B';    
            echo '合格です。';
            return;
        case 'C';
            echo '合格ですが追加課題があります。';
            return;
        case 'D';
            echo '不合格です。';
            return;
        default:
            echo '判定不明です。講師に問い合わせてください。';
            break;
    }
}
$Grade1 = 'A';
$Grade2 = 'G';

echo evaluateGrade($Grade1) . "\n";
echo evaluateGrade($Grade2) . "\n";
?>