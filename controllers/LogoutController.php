<?php
require_once __DIR__ . "/../include/auth.php";

logoutUser();
header('Location: ' . url('index.php?logged_out=1'));
exit;
?>