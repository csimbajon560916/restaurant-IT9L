<?php
require 'config.php';

$stmt = $pdo->query("SELECT * FROM menuitems");
$users = $stmt->fetchALL(PDO::FETCH_ASSOC);
?>