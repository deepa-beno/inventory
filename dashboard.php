<?php
session_start();
if (!isset($_SESSION['username'])) {
    header("Location: index.php");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Dashboard - ATI Inventory Management System</title>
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
     <ul >
        <li><a href="dashboard.php"><i class="fas fa-home"></i>-Dashboard</a></li>
        <li><a href="add_category.php"><i class="fas fa-list"></i>-Add Category</a></li>
        <li><a href="add_item.php"><i class="fas fa-box-open"></i>-Add Item</a></li>
        <li><a href="view_items.php"><i class="fas fa-table"></i>-View Items</a></li>
        <li><a href="logout.php"><i class="fas fa-sign-out-alt"></i>-Logout</a></li>
      </ul>
      
    </nav> 
    </header>

    <main class="main-content">
        <h1>Welcome, <?php echo $_SESSION['username']; ?>!</h1>
        
        <div class="card-container">
            <div class="card">
                <h3>Add Category</h3>
                <p>Create new inventory categories.</p>
                <a href="add_category.php" class="btn">Add</a>
            </div>

            <div class="card">
                <h3>Add Item</h3>
                <p>Insert new items into the system.</p>
                <a href="add_item.php" class="btn">Add</a>
            </div>

            <div class="card">
                <h3>View Inventory</h3>
                <p>Review all stored inventory items.</p>
                <a href="view_items.php" class="btn">View</a>
            </div>

    </main>
    </div>
</body>
</html>