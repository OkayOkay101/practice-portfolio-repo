 <?php
session_start();
?>
<!DOCTYPE html>
<html>
<body>

<?php
// remove all session variables
session_unset();

// destroy the session
session_destroy();
echo "Session variables are removed and session is destroyed.";
// You can also redirect to another page if needed
?>

</body>
</html> 