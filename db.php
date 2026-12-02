<?php

  $mysqli = new mysqli("localhost","2501518","9843591799sabitr@","db2501518");

  if ($mysqli -> connect_errno) {
    echo "Failed to connect to MySQL: " . $mysqli -> connect_error;
    exit();
  }
?>
