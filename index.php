<?php
/**
 * Root Router / Landing redirect
 * Direct file routing to pages/index.php to avoid directory trailing-slash issues
 */
header("Location: pages/index.php", true, 302);
exit();
?>