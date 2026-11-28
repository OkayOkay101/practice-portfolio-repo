
<?php


    if (isset($_POST['submit'])) {
    $name  = $_POST['username'];
    $pass1 = $_POST['pass'];
    echo $name . " " . $pass1;
}

?>