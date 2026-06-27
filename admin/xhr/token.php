<?php
// Generate a secure random token
$token = bin2hex(random_bytes(32)); 

$user_id = 123;

session_start();
$_SESSION['session_token'] = $token;
$_SESSION['user_id'] = $user_id;

echo "User ID: $user_id<br>";
echo "Session Token: $token";
