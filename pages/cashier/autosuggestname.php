<?php
require_once __DIR__ . '/connect.php';

if (!isset($db) || !$db) {
    echo 'Could not connect to the database.';
} else {
    if (isset($_POST['queryString'])) {
        $queryString = trim((string)$_POST['queryString']);

        if (strlen($queryString) > 0) {
            $stmt = $db->prepare("SELECT customer_name FROM customer WHERE customer_name LIKE ? LIMIT 10");
            $stmt->execute([$queryString . '%']);
            $rows = $stmt->fetchAll(PDO::FETCH_OBJ);

            if ($rows) {
                echo '<ul>';
                foreach ($rows as $result) {
                    if (isset($result->customer_name)) {
                        echo '<li onClick="fill(\''.addslashes($result->customer_name).'\');">'.htmlspecialchars($result->customer_name).'</li>';
                    }
                }
                echo '</ul>';
            } else {
                echo '<ul><li>No records found</li></ul>';
            }
        }
    } else {
        echo 'There should be no direct access to this script!';
    }
}
?>
