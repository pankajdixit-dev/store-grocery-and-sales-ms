<?php 
require_once __DIR__ . '/connect.php';

$a = isset($_POST['username']) ? trim($_POST['username']) : '';
$b = isset($_POST['password']) ? trim($_POST['password']) : '';

if ($a === '' || $b === '') {
    echo 0;
    exit();
}

try {
    if (!isset($db) || $db === null) {
        error_log("cashier/new_login.php: Database connection not available");
        echo 'db_error';
        exit();
    }

    $sql = "SELECT * FROM cashier WHERE username = ? AND password = ?";
    $query = $db->prepare($sql);
    $query->execute(array($a, $b));
    $row = $query->fetch(PDO::FETCH_ASSOC);

    if ($row && $query->rowCount() > 0) {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        $_SESSION['SESS_MEMBER_ID'] = $row['cashier_id'];
        $_SESSION['SESS_FIRST_NAME'] = $row['cashier_name'] ?? '';
        $_SESSION['SESS_LAST_NAME'] = $row['position'] ?? '';
        echo 1;
    } else {
        echo 0;
    }
} catch (Exception $e) {
    error_log("Cashier login error in new_login.php: " . $e->getMessage());
    echo 'db_error';
}
?>