<?php require_once __DIR__ . '/../../../_security/guard.php'; guard_require_admin(); ?>
<?php
include 'config.php';
// Build SQL with proper semicolons
$sql = "INSERT INTO myweb.users (username, password, email, magicnumber) VALUES ('chainuser', 'chainpass', 'chainemail', 456);";
$sql .= "INSERT INTO myweb.users (username, password, email, magicnumber) VALUES ('chainuser1', 'chainpass1', 'chainemail1', 789);";
$sql .= "INSERT INTO myweb.users (username, password, email, magicnumber) VALUES ('chainuser2', 'chainpass2', 'chainemail2', 101112);";

if ($conn->multi_query($sql)) {
  echo "New records created successfully.";
  
  // Optional: Loop through results (needed for multi_query)
  do {
    if ($result = $conn->store_result()) {
      $result->free();
    }
  } while ($conn->more_results() && $conn->next_result());

} else {
  echo "Error: " . $conn->error;
}

$conn->close();
?>
