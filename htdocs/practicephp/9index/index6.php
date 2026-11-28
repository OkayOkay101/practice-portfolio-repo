<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
<pre>
<?php

    $text = array("1", "2", "3", "4");

    $list = array("caesar"=>"julius" , "brand"=>"thing" , "tasa"=>1987);



    var_dump($text);
    echo "<br>";
        $list["tasa"] = 2024;

    var_dump($list);

    echo "$list[caesar]";
        echo "<br>";


    foreach ($list as $x => $y) {
  echo "$x: $y <br>";
}

        echo "<br>";

    foreach ($text as $x => $y) {
  echo "$x: $y <br>";
}

  $cars = array(
    array("Car1","2",3,4),
    array("Car2","2",3,4),
    array("Car3","2",3,4),
    array("Car4","2",3,4),
  );

  echo $cars[0][0].": In stock: ".$cars[0][1].", sold: ".$cars[0][2]."." . $cars[0][3].".<br>";
?>
</pre>
</body>
</html>