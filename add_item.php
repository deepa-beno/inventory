

<?php
include 'db.php';

$categories = $conn->query("SELECT * FROM categories");
  

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $item_name = $_POST['item_name'];
    $serial_no = $_POST['serial_no'];
    $purchase_date = $_POST['purchase_date'];
    $purchase_price = $_POST['purchase_price'];
    $quantity = $_POST['quantity'];
    $use_status = $_POST['use_status'];
    $location = $_POST['location'];
    $remarks = $_POST['remarks'];
    $category_id = $_POST['category_id'];


$stmt = $conn->prepare("INSERT INTO items (item_name, serial_no, purchase_date, purchase_price, quantity, use_status, location, remarks, category_id) VALUES (?, ?, ?, ?,?, ?, ?, ?, ?)");
    $stmt->bind_param("sssdisssi", $item_name, $serial_no, $purchase_date, $purchase_price, $quantity, $use_status, $location, $remarks, $category_id);
    $stmt->execute();

    ?>
    <div id="successMessage" class="alert">
       <h3>  Item Add Successfully!</h3>
    </div>
<?php
}

?>

<!DOCTYPE html>
<html>
<head>
    <title>Add Item</title>
    <link rel="stylesheet" href="style.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

</head>
<body>
    <header class="site-header">
        <div class="header-content">
            <img src="m3.jpg" alt="ATI Logo" class="logo">
            <h1>ATI Inventory Management System</h1>
        </div>
        <nav class="menu">
            <ul>
        <li><a href="dashboard.php"><i class="fas fa-home"></i>-Dashboard</a></li>
        <li><a href="add_category.php"><i class="fas fa-list"></i>-Add Category</a></li>
        <li><a href="add_item.php"><i class="fas fa-box-open"></i>-Add Item</a></li>
        <li><a href="view_items.php"><i class="fas fa-table"></i>-View Items</a></li>
        <li><a href="logout.php"><i class="fas fa-sign-out-alt"></i>-Logout</a></li>
            </ul>

                       <a href="dashboard.php" class="back-button">🔙 Back </a>

        </nav>
    </header>
<div class="login2">
    <h2>Add Inventory Item</h2>
    <form method="POST">
       <input type="text" name="item_name" placeholder="Item Name" required><br>

   <input type="text" name="serial_no" placeholder="Serial No" required><br>

  <input type="date" name="purchase_date" required><br>

  <input type="number" name="purchase_price" placeholder="Purchase Price" required><br>

    <input type="number" name="quantity" placeholder="Quantity" required><br>


  <select name="use_status" required>
    <option value="In Use">In Use</option>
    <option value="Not In Use">Not In Use</option>
  </select><br>

  <input type="text" name="location" placeholder="Location" required><br>

  <textarea name="remarks" placeholder="Remarks (optional)"></textarea><br>
  <!-- Category dropdown from DB -->
  <select name="category_id" required>
    <option value="">Select Category</option>
    <?php
      include 'db.php';
      $result = $conn->query("SELECT * FROM categories");
      while ($row = $result->fetch_assoc()) {
        echo "<option value='{$row['id']}'>{$row['category_name']}</option>";
      }
    ?>
  </select>

 <button type="submit">Add</button>
</form>

</div>
</body>
</html>