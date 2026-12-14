<?php
require_once __DIR__ . '/include/DatabaseClass.php';

$db = new Database();
$tables = array('users', 'host_profiles', 'stays', 'requests', 'messages', 'reviews', 'traveler_profiles', 'stay_images', 'complaints');

echo 'Connected to ' . DB_NAME . '<br>';
foreach ($tables as $table) {
    $row = $db->fetchOne("SELECT COUNT(*) AS total FROM $table");
    echo $table . ': ' . $row['total'] . '<br>';
}
?>
