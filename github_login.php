<?php
require 'github_config.php';

$authorizeURL = "https://github.com/login/oauth/authorize";
$params = [
    'client_id' => $clientID,
    'redirect_uri' => $redirectUri,
    'scope' => 'user', // you can add more scopes if needed
    'state' => uniqid() // CSRF protection
];

header('Location: ' . $authorizeURL . '?' . http_build_query($params));
exit;
?>
