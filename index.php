<?php
include "config.php";
include "utils/database.php";
include "utils/authorization.php";
include "utils/filesystem.php";

requireAuth();

// Close database after executing all scripts
$conn = null;
?>