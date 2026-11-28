<!DOCTYPE html>
<html>
<body>

<?php
$color = "red";
$fruit = "apple";
$x = 5;
$y = 10;
ECHO "Hello World!<br>";
echo "Hello World!<br>";
EcHo "Hello World!<br>";
echo "The color is $color and the fruit is $fruit.<br>";
echo "The color is {$color} and the fruit is {$fruit}.<br>";
echo "The sum of x and y is " . ($x + $y) . ".<br>";
echo "The sum of x and y is {$x} + {$y} = " . ($x + $y) . ".<br>";
var_dump($color, $fruit, $x, $y);
echo "<br>";
echo "<h1>Welcome to PHP!</h1>";
echo "<p>This is a paragraph.</p>";
echo "<p>This is a <strong>bold</strong> paragraph.</p>";
echo "<p>This is a <em>italic</em> paragraph.</p>";
echo "<p>This is a <a href='https://www.example.com'>link</a>.</p>";
echo "This ", "string ", "was ", "made ", "with multiple parameters.",
     " and this is another string with multiple parameters.<br>";
echo "<h3>$color</h3>";
echo "<h3>{$color}</h3>";
print "Hello";
/*echo "<a href='php1.php'>Go to PHP1</a><br>";
echo "<a href='sendmail.php'>Send Email</a><br>";
echo "<a href='phpinclude.php'>Go to PHPINCLUDE</a><br>";
echo "<a href='phpread.php'>Go to PHPREAD</a><br>";
echo "<a href='php2.php'>Go to PHP2</a><br>";
echo "<a href='phpupload.php'>Go to PHPUPLOAD</a><br>";
echo "<a href='phpcookie.php'>Go to PHPCOOKIE</a><br>";
echo "<a href='phpdeletecookie.php'>Go to PHPDELETECOOKIE</a><br>";
echo "<a href='phpsessions.php'>Go to PHPSESSIONS</a><br>";
echo "<a href='phpsessions2.php'>Go to PHPSESSIONS2</a><br>";
echo "<a href='phpsessionremove.php'>Go to PHPSESSIONREMOVE</a><br>";*/

$files = glob("*.php"); // Get all PHP files in current directory

foreach ($files as $file) {
    if ($file !== basename(__FILE__)) { // Skip current file
        echo "<a href='$file'>Go to $file</a><br>";
    }
}


?>

</body>
</html>
