


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>

<form action="php2.php" method="post">
<label for="name">Name:</label>
<input type="text" id="name" name="name"><br>
<label for="email">Email:</label>
<input type="emal" id="email" name="email"><br>

<input type="submit" value="Send">


</form>
    <?php
    $inf = INF;
        echo "The value of inf is: $inf <br>";
        echo "Hello, World!";
        $cars = array("Volvo", "BMW", "Toyota");
        var_dump($cars);
        echo "<br>";

    ?>
</body>
</html>