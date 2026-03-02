<?php
$conn = new mysqli($mysql_hostname, $mysql_username, $mysql_password, $mysql_database_name);

if ($conn->connect_error) {
  die("Server can't connect to database: " . $conn->connect_error);
}

?>