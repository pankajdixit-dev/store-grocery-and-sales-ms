<?php
require_once __DIR__ . '/connect.php';

if (!isset($db) || !$db) {
    echo 'Could not connect to the database.';
} else {
    if (isset($_POST['queryString'])) {
        $queryString = trim((string)$_POST['queryString']);

        if (strlen($queryString) > 0) {
            $c = 'credit';
            $stmt = $db->prepare("SELECT invoice_number, name FROM sales WHERE type = ? AND name LIKE ? LIMIT 10");
            $stmt->execute([$c, $queryString . '%']);
            $rows = $stmt->fetchAll(PDO::FETCH_OBJ);

            if ($rows) {
                echo '<ul>';
                foreach ($rows as $result) {
                    if (isset($result->invoice_number) && isset($result->name)) {
                        echo '<li onClick="fill(\''.addslashes($result->invoice_number).'\');">'.htmlspecialchars($result->name).' - '.htmlspecialchars($result->invoice_number).'</li>';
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
