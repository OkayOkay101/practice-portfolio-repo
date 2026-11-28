<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    
</body>
<?php
function recursive($n){
    if ($n == 0){
        return 1;
    } else {
         return $n + recursive($n - 1);
    }
}

echo recursive(3);
?>
</html>