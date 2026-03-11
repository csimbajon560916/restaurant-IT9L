<?php
require 'config.php';

if (isset($_GET['delete'])) {
    $customer_id = $_GET['delete'];
    $item_id = $_GET['delete'];

    $stmt = $pdo->prepare("DELETE FROM customers WHERE customer_id = ?");
    $stmt->execute([$customer_id]);

    $stmt = $pdo->prepare("DELETE FROM menuitems WHERE item_id = ?");
    $stmt->execute([$item_id]);
}
?>