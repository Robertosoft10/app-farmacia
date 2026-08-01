<?php
session_start();
session_unset();
session_destroy();
header("Cache-Control: no-cache, must-revalidate");
header('location: /../app-farmacia/index.php');
exit;
?>