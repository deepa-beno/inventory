<?php
include 'db.php';
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $category_name = $_POST['category_name'];

    $stmt = $conn->prepare("INSERT INTO categories (category_name) VALUES (?)");
    $stmt->bind_param("s", $category_name);

    if ($stmt->execute()) {
        echo "<script>alert('Category added successfully!'); window.location.href='add_category.php';</script>";
    } else {
        echo "Error: " . $stmt->error;
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Add Category</title>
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
<div class="login">
    <h2>Add Inventory Category</h2>
    <form method="POST" action="">
        <label for="category_name">Select or Enter Category:</label>
        <select name="category_name">
            <option value="Electronic Devices">Electronic Devices</option>
            <option value="Furniture">Furniture</option>
            <option value="Other">-- Enter Manually Below --</option>
        </select>
        <input type="text" name="category_name" placeholder="Custom Category (optional)">
        <button type="submit">Add</button>
    </form>
</div>
</body>
</html>