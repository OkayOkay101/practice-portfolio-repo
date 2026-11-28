<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php
        $x = 0;

        echo "My First Php Script";

        echo 'PHP version ' . phpversion();

        echo "<h2> Global and Local variable</h2>";

        $x = 5;

        function myTest(){
            
            $x = 9;
            echo "<p>Variable x อยู่ภายในฟังก์ชั่น = $x</p>";

        }
        myTest();

        echo "<p>Variable x อยู่ภายนอกฟังก์ชั่น = $x</p>";

        echo "<h2>PHP Data type ชนิดข้อมูลใน PHP</h2>";

        $str1 = "Hello World!";
        $str2 = "Hello World!";

        echo "แสดงชนิดข้อมูล string ใช้เครี่องหมาย \' และ \"";

        echo $str1;
        echo "<br>";
        echo $str2;
        echo "<p>--------------------------</p>";
        $a = 5985;
        $b = 123.456;
        $c = true;

        echo "แสดงชนิดข้อมูลและค่าตัวแปรด้วย var_dump";

        var_dump($a);
        echo "<br>";
        var_dump($b);
        echo "<br>";
        var_dump($c);
        echo "<p>--------------------</p>";

        echo "แสดง array<br>";

        $car = array("Volvo","BMW","Toyota");
        var_dump($car);

        echo "<p>----------------</p>";
        echo "แสดงค่า null <br>";
        $var = "Hello world";
        $var = null;
        var_dump($var);


        echo "การใช้ฟังก์ชั่นเกี่ยงข้อง string";
        $hello = "Hello World!";
        echo "ความยาวของตัวแปร hello :".strlen($hello);
        echo "<br>";
        echo "จำนวนค่าของข้อความ :".str_word_count($hello);
        echo "<br>";
        echo "สลับที่ข้อความ :".strrev($hello);
        echo "<br>";
        echo "หาตำแหน่ง w ในข้อความ :".strpos($hello,"W");
        echo "<br>";
        echo "แทนค่าในตัวแปร :".str_replace($hello,"Bye", $hello);
        echo "<p>----------------</p>";

        echo "การใช้ฟังก์ชั่นเกี่ยวกับการคำนวณ <br>";
        echo "p1() คำนวณค่าวงกลม";
        echo "<br>";
        $r = 5;
        echo "เส้นรอบวงของวงกลมที่มีรัศมี $r มีค่า". 2*pi()*$r;
        echo "พึ้นที่วงกลม $r มีค่า". pi()*pow($r,2 );

        $arr1 = array(0,150,30,20,-0,-200);
        echo "ค่าที่น้อยที่สุดในตัวแปร arr1 =".min($arr1);
        echo "<br>";
        echo "ค่าที่มากที่สุดในตัวแปร arr1 =".max($arr1);
        echo "<br>";

        $m = 49.60; $n = 79.49;
        echo "ค่า round ของ $m = ".round($m);

        echo "<br>";
        echo "ค่า round ของ $n = ".round($n);

        echo "ค่า round ของ pi() ทศนิยม 2 ตำแหน่ง =".round(pi(),3);

        echo "<p>------------------</p>";
        echo "การใช้ conditional assignment operator";
        $score = 75;
        $result = $score>50?"ผ่าน":"ตก";
        echo "คะแนนที่ได้ $score มีผลการเรียนเป็น :" .$result;
        echo "<br>";
        echo "คะแนนที่ได้" .$score. "มีผลการเรียนเป็น :" .$result;


        //phpinfo();

        
    ?>
</body>
</html>