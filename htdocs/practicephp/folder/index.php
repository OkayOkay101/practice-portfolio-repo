<a href="page2.php">Page 2</a>
<a href="api.php">API Example</a>
<?php

    $meat = array("beef", "chicken", "pork", "lamb");
    $vegetables = array("carrot", "broccoli", "spinach", "potato");

    $meat[] = "turkey";

    echo $meat[0] . "<br>";
    echo $vegetables[2] . "<br>";

    echo count($meat) . "<br>";

    for ($i = 0; $i < count($meat); $i++) {
        echo $meat[$i] . "<br>";
    }

    foreach ($vegetables as $veg) {
        echo "I like " .$veg . "<br>";
    }

    for ($i = 0; $i <= 5; $i++){
        echo "$i <br>";
    }

    while (count($meat) > 0) {
        echo count($meat) . "<br>";
        array_pop($meat);

    }

    $q = 10;
    $r = 5;
    $boolean = true;

    if ($q > 10) {
        echo "yay";
    } else if ($q == 10) {
        echo "equal";
    } else {
        echo "nope";
    }
    echo "<br>";

    if ($r = 5 && $boolean) {
        echo "cd";
    } else {
        echo "nope";
    }

    if ($q == 8 || $r == 5) {
        echo "yea";
    } else {
        echo "nope";
    }
?>