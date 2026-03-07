<?php

try {
  $conn = new PDO("mysql:host=$mysql_hostname;dbname=$mysql_database_name", $mysql_username, $mysql_password);
  $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch(PDOException $e) {
  die("Connection failed: " . $e->getMessage());
}

function execDB($query, $args = []) {
  global $conn;
  $stmt = $conn->prepare($query);
  $stmt->execute($args);
  return $stmt;
}

?>