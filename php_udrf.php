<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>การใช้ User-define Function ฟังค์ชั่นที่สร้างขึ้นเอง</title>
</head>
<body>
    <?php
        echo "ผลบวกของ 10 กับ 20 คือ " . sum(10, 20) . "<br>";
        echo "ผลบวกของ 15 กับ 25 คือ " . sum(15, 25) . "<br>";

        $a = 30; 
        $b = 45;
        echo "ผลบวกของ $a กับ $b คือ " . sum($a, $b) . "<br>";
        echo "<br>";

        $num = 50;
        echo "ค่าของ num ก่อนเรียกใช้ฟังค์ชั่น add_five() คือ $num<br>";

        $new_value = add_five($num);
        echo "ค่าของ num หลังเรียกใช้ฟังค์ชั่น add_five() คือ $new_value<br>";
    ?>
    <h2>ตัวอย่าง function ที่มีพารามิเตอร์หลายตัว</h2>

    <?php
    function sumListOfNumbers(...$x) {
    $n = 0;
    $len = count($x);
    for ($i = 0; $i < $len; $i++) {
        $n += $x[$i];
            }
        return $n;
        }
    echo "ผลบวกของตัวเลข 5, 10, 15 คือ " . sumListOfNumbers(5, 10, 15) . "<br>";
    echo "ผลบวกของตัวเลข 1, 2, 3, 4, 5, 6, 7, 8, 9, 10 คือ " .
     sumListOfNumbers(1,2,3,4,5,6,7,8,9,10) . "<br>";

    function myFamily($lastName, ...$firstNames){
    $len = count($firstNames);
    for($i = 0; $i < $len; $i++){
        echo "สมาชิก คนที่ " . ($i+1) . " : " . $firstNames[$i] . " " . $lastName . "<br>";
            }
        }
    myFamily("สายลม", "สมชาย", "สมศักดิ์", "สมหมาย", "สมพร");
    ?>
   <h2>ตัวอย่าง function ที่มีพารามิเตอร์ค่าเริ่มต้น</h2>
<?php
    function thai_date($strDate = "now") {

        
        $timestamp = strtotime($strDate);
        $strYear = date("Y", $timestamp) + 543;
        $strMonth = date("n", $timestamp);
        $strDay = date("j", $timestamp);
        $thaiMonthName = [
            "", "มกราคม", "กุมภาพันธ์", "มีนาคม", "เมษายน", "พฤษภาคม",
            "มิถุนายน", "กรกฎาคม", "สิงหาคม", "กันยายน",
            "ตุลาคม", "พฤศจิกายน", "ธันวาคม"
        ];

        $strMonthThai = $thaiMonthName[$strMonth];

        return "$strDay $strMonthThai พ.ศ. $strYear";
    }

    echo thai_date("2025-12-11") . "<br>";
    echo thai_date();
?>

</body>
</html>

<?php
    function sum($num1, $num2){
        return $num1 + $num2;
    }

    function add_five($num){
        $value = $num + 5;
        echo "ค่าภายในฟังค์ชั่น add_five() คือ $value<br>";
        return $value;
    }
?>
