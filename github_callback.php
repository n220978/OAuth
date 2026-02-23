<?php
 /*require 'github_config.php';

if (isset($_GET['code'])) {
    $code = $_GET['code'];

    // Exchange code for access token
    $url = "https://github.com/login/oauth/access_token";
    $data = [
        'client_id' => $clientID,
        'client_secret' => $clientSecret,
        'code' => $code,
        'redirect_uri' => $redirectUri
    ];

    $options = [
        'http' => [
            'header' => "Content-type: application/x-www-form-urlencoded\r\nAccept: application/json\r\n",
            'method' => 'POST',
            'content' => http_build_query($data)
        ]
    ];

    $context = stream_context_create($options);
    $result = file_get_contents($url, false, $context);
    $response = json_decode($result, true);
    $accessToken = $response['access_token'];

    // Fetch user data
    $userData = file_get_contents("https://api.github.com/user", false, stream_context_create([
        'http' => [
            'header' => "User-Agent: PHP\r\nAuthorization: token $accessToken"
        ]
    ]));

    $user = json_decode($userData, true);

    // Display user info with branding
    echo "<h2>Welcome, " . htmlspecialchars($user['login']) . "!</h2>";
    echo "<img src='" . htmlspecialchars($user['avatar_url']) . "' width='100'/>";
    echo "<p>GitHub ID: " . htmlspecialchars($user['id']) . "</p>";
    echo "<p>Name + ID Branding: Sahithi_12345</p>"; // Example branding
} else {
    echo "Error: GitHub login failed!";
}
*/
?> 
<!--
<!DOCTYPE html>
<html>
    <head>
        <title>Github Callback</title>
    </head>
    <body style="background-image:url('watermark.png'); background-size: 50%; background-repeat: no-repeat; background-position: center; opacity: 0.9;">

    </body>
</html> -->



<?php
require 'github_config.php';
$user = null;

if (isset($_GET['code'])) {
    $code = $_GET['code'];

    // Exchange code for access token
    $url = "https://github.com/login/oauth/access_token";
    $data = [
        'client_id' => $clientID,
        'client_secret' => $clientSecret,
        'code' => $code,
        'redirect_uri' => $redirectUri
    ];

    $options = [
        'http' => [
            'header' => "Content-type: application/x-www-form-urlencoded\r\nAccept: application/json\r\n",
            'method' => 'POST',
            'content' => http_build_query($data)
        ]
    ];

    $context = stream_context_create($options);
    $result = file_get_contents($url, false, $context);
    $response = json_decode($result, true);
    $accessToken = $response['access_token'];

    // Fetch user data
    $userData = file_get_contents("https://api.github.com/user", false, stream_context_create([
        'http' => [
            'header' => "User-Agent: PHP\r\nAuthorization: token $accessToken"
        ]
    ]));

    $user = json_decode($userData, true);

} else {
    $error = "GitHub login failed!";
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>GitHub Callback</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            text-align: center;
            background-image: url('watermark.png'); /* watermark */
            background-size: 50%;
            background-repeat: no-repeat;
            background-position: center;
            opacity: 0.95;
            padding-top: 50px;
        }
        img.avatar {
            border-radius: 50%;
            margin-top: 20px;
        }
        .branding {
            font-weight: bold;
            margin-top: 20px;
            color: #333;
            font-size: 18px;
        }
    </style>
</head>
<body>
    <?php if ($user): ?>
        <h2>Welcome, <?= htmlspecialchars($user['login']) ?>!</h2>
        <img class="avatar" src="<?= htmlspecialchars($user['avatar_url']) ?>" width="100" />
        <p>GitHub ID: <?= htmlspecialchars($user['id']) ?></p>
        <div class="branding">Name + ID Branding: Sahithi_12345</div>
    <?php else: ?>
        <h2><?= $error ?? 'Error occurred' ?></h2>
    <?php endif; ?>
</body>
</html>
