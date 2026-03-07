<?php

$userid = null;

if (isset($_GET["username"]) && isset($_GET["password"])) {
    getUIDByLogin($_GET["username"], $_GET["password"]);
    
} elseif (isset($_POST["username"]) && isset($_POST["password"])) {
    getUIDByLogin($_POST["username"], $_POST["password"]);

} elseif (isset($_GET["token"])) {
    getUIDByToken($_GET["token"]);

} elseif (isset($_POST["token"])) {
    getUIDByToken($_POST["token"]);

} elseif (isset($_COOKIE["token"])) {
    getUIDByToken($_COOKIE["token"]);

}

function getUIDByLogin($username, $password) {
    global $userid;
    $result = execDB("SELECT id, password_hash FROM users WHERE username=?", [$username]);
    if ($result->rowCount() > 0) {
        while ($row = $result->fetch()) {
            if (password_verify($password, $row['password_hash'])) {
                $userid = $row['id'];
            }
        }
    }
}

function getUIDByToken($token) {
    global $userid;
    $result = execDB("SELECT user_id FROM sessions WHERE token=?", [$token]);
    if ($result->rowCount() > 0) {
        $userid = $result->fetch()['user_id'];
    }
}

function requireAuth() {
    global $userid;
    if (is_null($userid)) {
        http_response_code(401);
        die("401 - Unauthorized");
    }
}

?>