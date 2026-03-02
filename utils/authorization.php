<?php

if (isset($_GET["username"]) && isset($_GET["password"])) {
    //
} elseif (isset($_POST["username"]) && isset($_POST["password"])) {
    //
} elseif (isset($_COOKIE["token"])) {
    //
} else {
    //
}

// 1. SECURITY CHECK (Check if ?p= matches our password)
// if (!isset($_GET['p']) || $_GET['p'] !== $password) {
//     header("HTTP/1.1 404 Not Found");
//     echo "<h1>404 Not Found</h1>";
//     echo "The requested URL was not found on this server.";
//     exit;
// }


?>