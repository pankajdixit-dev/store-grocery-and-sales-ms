<?php
require_once __DIR__ . '/connect.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Check whether the session variable SESS_MEMBER_ID is present or not
if (!isset($_SESSION['SESS_MEMBER_ID']) || (trim($_SESSION['SESS_MEMBER_ID']) == '')) {
    header("Location: ../index.php");
    exit();
}

$session_id = $_SESSION['SESS_MEMBER_ID'];
$session_cashier_name = 'Cashier';

if (isset($db) && $db !== null) {
    try {
        $query = $db->prepare("SELECT * FROM cashier WHERE cashier_id = ?");
        $query->execute(array($session_id));
        $row = $query->fetch(PDO::FETCH_ASSOC);
        if ($row && isset($row['cashier_name'])) {
            $session_cashier_name = $row['cashier_name'];
        }
    } catch (Exception $e) {
        error_log("cashier auth.php query error: " . $e->getMessage());
    }
}
?>