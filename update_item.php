<?php
include 'db.php';
if (!isset($_GET['id']) || empty($_GET['id'])) {
    die("Error: No item ID provided.");
}

$id = intval($_GET['id']); // Sanitize input

// Fetch current item details
$item_query = $conn->prepare("SELECT * FROM items WHERE item_id = ?");
$item_query->bind_param("i", $id);
$item_query->execute();
$item_result = $item_query->get_result();

if ($item_result->num_rows === 0) {
    die("Error: Item not found.");
}
$item = $item_result->fetch_assoc();

// Fetch categories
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


   $stmt = $conn->prepare("UPDATE items SET item_name = ?, serial_no =?, purchase_date = ?, purchase_price = ?, quantity = ?, use_status = ?, location = ?, remarks = ?, category_id=?  WHERE item_id = ?");
    $stmt->bind_param("sssdissssi",$item_name, $serial_no, $purchase_date, $purchase_price, $quantity, $use_status, $location, $remarks, $category_id, $id);
    $stmt->execute();

   if ($stmt->execute()) {
        header("Location: view_items.php");
        exit;
    } else {
        echo "Error updating item: " . $stmt->error;
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Item</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="login">
    <h2>Edit Inventory Item</h2>
    <form method="POST">
        Item Name:<br>
        <input type="text" name="item_name" value="<?= $item['item_name'] ?>" required><br>
         
        Serial No:<br>
        <input type="text" name="serial_no" value="<?= $item['serial_no'] ?>" required><br>

        Purchase Date:<br>
        <input type="date" name="purchase_date" value="<?= $item['purchase_date'] ?>" required><br>

        Purchase Price:<br>
        <input type="text" name="purchase_price" value="<?= $item['purchase_price'] ?>" required><br>
        
         Quantity:<br>
        <input type="text" name="quantity" value="<?= $item['quantity'] ?>" required><br>
        
        Use Status:<br>
        <select name="use_status">
            <option value="In Use" <?= $item['use_status'] === 'In Use' ? 'selected' : '' ?>>In Use</option>
            <option value="Not In Use" <?= $item['use_status'] === 'Not In Use' ? 'selected' : '' ?>>Not In Use</option>
        </select><br>

        Location:<br>
        <input type="text" name="location" value="<?= htmlspecialchars($item['location']) ?>"><br>
        Remarks:<br>
        <textarea name="remarks"><?= htmlspecialchars($item['remarks']) ?></textarea><br>

         Category:<br>
        <input type="text" name="category_id" value="<?= $item['category_id'] ?>" required><br>
        

        <button type="submit">Update</button>
    </form>
</div>
</body>
</html>