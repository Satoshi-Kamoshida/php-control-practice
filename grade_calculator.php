<!DOCTYPE html>
<html lang="ja">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>成績判定システム</title>
</head>

<body>
    <h1>成績判定システム</h1>

    <h2>【個別成績】</h2>

    <?php
    $students = [
        ["name" => "田中太郎", "score" => 85],
        ["name" => "佐藤花子", "score" => 92],
        ["name" => "鈴木一郎", "score" => 78],
        ["name" => "高橋美咲", "score" => 65],
        ["name" => "伊藤健太", "score" => 58],
    ];

    foreach ($students as $student) {
        if ($student["score"] >= 90) {
            $evaluation = "A";
            $judge = "優秀";
        } elseif ($student["score"] < 90 && $student["score"] >= 80) {
            $evaluation = "B";
            $judge = "良好";
        } elseif ($student["score"] < 80 && $student["score"] >= 70) {
            $evaluation = "C";
            $judge = "普通";
        } elseif ($student["score"] < 70 && $student["score"] >= 60) {
            $evaluation = "D";
            $judge = "要努力";
        } elseif ($student["score"] < 60) {
            $evaluation = "F";
            $judge = "不合格";
        }

        echo $student["name"] . ":" .
            $student["score"] . "点 - 評価" .
            $evaluation . "(" . $judge . ")<br>";
    }
    ?>
    <h2>【統計情報】</h2>
    <?php
    $total = 0;
    $pass = 0;
    $fail = 0;
    foreach ($students as $student) {
        $total += $student["score"];
        if ($student["score"] >= 60) {
            $pass++;
        }
        if ($student["score"] < 60) {
            $fail++;
        }
    }
    ;
    $average = $total / count($students);


    echo "合格者数:" . $pass . "人<br>";
    echo "不合格者数:" . $fail . "人<br>";
    echo "平均点:" . $average . "点";



    ?>

</body>

</html>