<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php
    $name = "25";
    $age = 25;
    $meters = 1.75;
    $isStudent = true;

    $agestring = (string)$age;
    $nameint = (int)$name;

    //var_dump($nameint,$agestring,$meters,$isStudent);

    $stringNumberA = "123.45";
    $intNumber = 100;
    $floatNumber = 99.99;
    $boolValue = true;

    $stringintA = (int)$stringNumberA;
    $stringfloatA = (float)$stringNumberA;

    $intstringB = (string)$intNumber;

    $floatintC = (int)$floatNumber;

    $boolstringD = (string)$boolValue;
    $boolintD = (int)$boolValue;

    var_dump($stringintA,$stringfloatA,$intstringB,$floatintC,$boolstringD,$boolintD );



?>
</body>
</body>
</html>