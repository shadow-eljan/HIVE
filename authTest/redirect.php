<?php

require __DIR__. "/vendor/autoload.php";

$client = new Google\Client;

$client -> setClientId("675781384820-35k4q04tfdeecdv3qisdua194eptaab4.apps.googleusercontent.com");
$client -> setClientSecret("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");
$client -> setRedirectUri("http://localhost/authTest/redirect.php");

if (!isset($_GET["code"])) {
    exit("Login Failed");
}

$token = $client->fetchAccessTokenWithAuthCode($_GET["code"]);

$client -> setAccessToken($token["access_token"]);

$oauth = new Google\Service\Oauth2($client);

$userInfo = $oauth->userinfo->get();

var_dump(
    $userInfo->email,
    $userInfo->familyName,
    $userInfo->givenName,
    $userInfo->name
);