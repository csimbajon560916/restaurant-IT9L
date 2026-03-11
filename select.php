<?php

require "config.php";



$customers = $pdo->query("SELECT * FROM customers")->fetchAll(PDO::FETCH_ASSOC);



$menu = $pdo->query("SELECT * FROM menuitems")->fetchAll(PDO::FETCH_ASSOC);



$sql = "SELECT 

      o.order_id,

      CONCAT(c.first_name, ' ', c.last_name) AS customer_name, 

      m.dish_name, 

      o.order_date,

      (m.price * o.quantity) AS total_price

    FROM orders o

    JOIN customers c ON o.customer_id = c.customer_id

    JOIN menuitems m ON o.item_id = m.item_id

    ORDER BY o.order_date DESC";



$orders = $pdo->query($sql)->fetchAll(PDO::FETCH_ASSOC);

?>