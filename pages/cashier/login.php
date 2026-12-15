<?php
// Start session safely
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/connect.php';

$errmsg_arr = array();
$errflag = false;

$username = isset($_POST['username']) ? trim($_POST['username']) : '';
$password = isset($_POST['password']) ? trim($_POST['password']) : '';

if ($username === '') {
    $errmsg_arr[] = 'Username missing';
    $errflag = true;
}
if ($password === '') {
    $errmsg_arr[] = 'Password missing';
    $errflag = true;
}

if ($errflag) {
    $_SESSION['ERRMSG_ARR'] = $errmsg_arr;
    session_write_close();
    header("Location: ../index.php");
    exit();
}

try {
    if (!isset($db) || $db === null) {
        throw new Exception("Database connection unavailable");
    }

    $stmt = $db->prepare("SELECT * FROM cashier WHERE username = ? AND password = ?");
    $stmt->execute([$username, $password]);
    $member = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($member) {
        session_regenerate_id(true);
        $_SESSION['SESS_MEMBER_ID'] = $member['cashier_id'];
        $_SESSION['SESS_FIRST_NAME'] = $member['cashier_name'];
        $_SESSION['SESS_LAST_NAME'] = $member['position'];
        session_write_close();
        header("Location: home.php");
        exit();
    } else {
        $_SESSION['ERRMSG_ARR'] = ['Invalid username or password'];
        session_write_close();
        header("Location: ../index.php");
        exit();
    }
} catch (Exception $e) {
    error_log("Cashier login error: " . $e->getMessage());
    $_SESSION['ERRMSG_ARR'] = ['Login failed: Database error'];
    session_write_close();
    header("Location: ../index.php");
    exit();
}
?>