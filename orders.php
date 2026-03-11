<?php

require 'insert.php';

require 'update.php';

require 'delete.php';

require 'select.php';

?>


<div class="header-row">
   <button onclick="window.location.href = 'orders.php'">Orders</button>
  <button onclick="window.location.href = 'Customer.php'">Customers</button>
  <button onclick="window.location.href = 'Menu.php'">Menu Items</button>
</div>



<?php

// CHECK IF EDIT MODE

$editUser = null;



if (isset($_GET['edit'])) {

  $users_id = $_GET['edit'];

  $stmt = $pdo->prepare("SELECT * FROM users WHERE users_id = ?");

  $stmt->execute([$users_id]);

  $editUser = $stmt->fetch(PDO::FETCH_ASSOC);

}

?>
<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Simple PDO Crud</title>
    <link rel="stylesheet" href = "styles.css"> 
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
  </head>
  <body>



<!-- ADD / UPDATE FORM -->
<div class="container">
<h3><?= $editUser ? 'Update User' : 'Place New Order' ?></h3>



<form method="POST">

  

  <?php if (!empty($editUser)): ?>

    <input type="hidden" name="users_id" value="<?= $editUser['users_id'] ?>">

  <?php endif; ?>



  

  <label for="customer-choice">Customer:</label>
  <select name="customer" id="customer-choice">
  <option value="Cyril">Cyril</option>
  <option value="Christian">Christian</option>
  <option value="Simbajon">Simbajon</option>
</select>
  
  <label for="customer-choice" >Menu Item:</label>
  <select name="menu" id="customer-choice">
  <option value="Cyril">Cyril</option>
  <option value="Christian">Christian</option>
  <option value="Simbajon">Simbajon</option>
</select>

  <label>Quantity:</label>
  <input type="text" name="quantity" placeholder="Quantity" required><br>

  
  


  <!-- Submit buttons -->

  <?php if (!empty($editUser)): ?>

    <button type="submit" name="update">Update</button>

    <a href="landing.php">Cancel</a>

  <?php else: ?>

    <button type="submit" name="add_order" class="btn btn-primary mt-3">Submit Order</button>

  <?php endif; ?>

</form>
  </div>


<hr>



<!-- USER TABLE -->

<h3>User List</h3>



<table border="1" cellpadding="10">

  <tr>

    <th>ID</th>

    <th>Customer</th>

    <th>Dish</th>

    <th>Total</th>
    
    <th>Date</th>

    <th>Action</th>



  </tr>



  <?php foreach ($orders as $user): ?>

  <tr>

    <td>#<?= $user['order_id'] ?></td>

   <td><?= htmlspecialchars($user['customer_name']) ?></td>

   <td><?= htmlspecialchars($user['dish_name']) ?></td>

   <td>P<?= number_format($user['total_cost'], 2) ?></td>

   <td><?= $user['order_date'] ?></td>

   <td><a href="delete.php?delete_order=<?= $user['order_id'] ?>" onclick="return confirm('Cancel order?')">Delete</a></td>

  </tr>

  <?php endforeach; ?>

</table>
</body>
</html>

