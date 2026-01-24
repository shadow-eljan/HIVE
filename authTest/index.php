<?php
require __DIR__. "/vendor/autoload.php";

$client = new Google\Client;

$client -> setClientId("675781384820-35k4q04tfdeecdv3qisdua194eptaab4.apps.googleusercontent.com");
$client -> setClientSecret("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");
$client -> setRedirectUri("http://localhost/authTest/redirect.php");

$client -> addScope("email");
$client -> addScope("profile");

$url = $client->createAuthUrl();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login /w Google</title>
</head>
<body>
    <a href="<?= $url ?>">Sign in with Google</a>
</body>
</html>