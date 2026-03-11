<?php
require 'config.php';

if (isset($_POST['add'])) {

    $first_name = $_POST['fname'];
    $last_name = $_POST['lname'];
    $phone_number = $_POST['phone'];
    
    

    $stmt = $pdo->prepare("INSERT INTO customers (first_name, last_name, phone_number)
    VALUES (?, ?, ?)");
    $stmt->execute([$first_name, $last_name, $phone_number]);

    $users_id = $pdo->lastInsertId();


    echo "New costumer added successfully!";
}

if (isset($_POST['save'])) {

    $dish_name = $_POST['dish_name'];
    $price = $_POST['price'];
    $category = $_POST['category'];
    
    

    $stmt = $pdo->prepare("INSERT INTO menuitems (dish_name, price, category)
    VALUES (?, ?, ?)");
    $stmt->execute([$dish_name, $price, $category]);

    $users_id = $pdo->lastInsertId();

    echo "Item added successfully!";
}

if (isset($_POST['add_order'])) {

 $customer_id = $_POST['customer_id'];

 $item_id  = $_POST['item_id'];

 $quantity  = $_POST['quantity'];

 $order_date = date('Y-m-d H:i:s');



 $stmt = $pdo->prepare("INSERT INTO orders (customer_id, item_id, order_date, quantity) VALUES (?, ?, ?, ?)");

 $stmt->execute([$customer_id, $item_id, $order_date, $quantity]);

 header("Location: landing.php?page=orders");

 exit();

}
?>

