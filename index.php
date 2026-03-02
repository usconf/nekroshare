<?php
include "config.php";
include "utils/database.php";
include "utils/authorization.php";
include "utils/filesystem.php";

// Close database after executing all scripts
$conn->close();
?>