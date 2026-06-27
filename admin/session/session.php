<?php
session_start();
include '../../classes/Crud.php';
include 'deviceInfo.php';

ini_set('display_errors', 1);

$crud = new Crud();
$details = $crud->Read("details", "1 ORDER BY id DESC LIMIT 1");

$appName = $details[0]['app_name'];
$appNameLower = strtolower($appName);

date_default_timezone_set('Asia/Kolkata');

$connection = new DbConfig();
$con = $connection->connect();

$email = $_POST['email'];
$password = $_POST['password'];

$salt = '}#f4ga~g%7hjg4&j(7mk?/!bj30ab-wi=6^7-$^R9F|GK5J#E6WT;IO[JN';
$hash = hash('sha512', $password . $salt);

// ✔️ FIRST CHECK ONLY EMAIL + HASH
$stmt = $con->prepare("SELECT * FROM users WHERE (user_email=:email OR username=:email) AND password=:pass");
$stmt->execute([
    ':email' => $email,
    ':pass'  => $hash
]);

$row = $stmt->fetch(PDO::FETCH_ASSOC);

if ($stmt->rowCount() == 1) {

    // STATUS CHECKS
    if ($row['status'] == 0) {
        $_SESSION['errorLogin'] = "Your ID is not active.";
        header("location: ../login");
        exit;
    }
    if ($row['status'] == 2) {
        $_SESSION['errorLogin'] = "You Have Been Banned!";
        header("location: ../login");
        exit;
    }
    if ($row['status'] == 3) {
        $_SESSION['errorLogin'] = "Former Members require a different pass.";
        header("location: ../login");
        exit;
    }

    // ✔️ CREATE NEW LOGIN TOKEN
    $token = bin2hex(random_bytes(32)); 

    // ✔️ STORE TOKEN IN DATABASE (so other devices log out)
    $update = $con->prepare("UPDATE users SET session_token=:token WHERE user_id=:id");
    $update->execute([
        ':token' => $token,
        ':id'    => $row['user_id']
    ]);

    // ✔️ STORE IN SESSION
    $_SESSION['session_token'] = $token;

    // SESSION VARIABLES
    $_SESSION[$appNameLower . '_email'] = $email;
    $_SESSION['this_user_id'] = $row['user_id'];
    $_SESSION['this_user_name'] = $row['name'] . " " . $row['surname'];
    $_SESSION['this_user_username'] = $row['username'];
    $_SESSION['userType'] = $row['user_type'];
    $_SESSION['userMail'] = $row['user_email'];
    $_SESSION['userPhone'] = $row['user_phone'];
    $_SESSION['user_image'] = $row['user_image'];
	// $_SESSION['session_token']= $row['session_token'];
    // DEVICE INFO
    $os = getOs();
    $browser = getBrowser();
    $ip = $_SERVER['REMOTE_ADDR'];
    $login_date = date('Y-m-d');
    $login_time = date('H:i:s');

    $sql2 = $con->prepare("INSERT INTO login_details (user_id, os, browser, ip, login_date, login_time)
                           VALUES (:uid, :os, :br, :ip, :d, :t)");
    $sql2->execute([
        ':uid' => $row['user_id'],
        ':os'  => $os,
        ':br'  => $browser,
        ':ip'  => $ip,
        ':d'   => $login_date,
        ':t'   => $login_time
    ]);

    $_SESSION['errorLogin'] = "";
    header("location: ../index");
    exit;

} else {

    $_SESSION['errorLogin'] = "Username or Password is incorrect!";
    header("location: ../login");
    exit;
}
?>
