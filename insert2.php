<?php
require 'config.php';

if (isset($_POST['save'])) {

    $dish_name = $_POST['dish_name'];
    $price = $_POST['price'];
    $category = $_POST['category'];
    
    

    $stmt = $pdo->prepare("INSERT INTO menuitems (dish_name, price, category)
    VALUES (?, ?, ?)");
    $stmt->execute([$dish_name, $price, $category]);

    $users_id = $pdo->lastInsertId();

    echo "User and Order added successfully!";
}
?>

