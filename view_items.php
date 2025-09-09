<?php
include 'db.php';

$search = '';
if (isset($_GET['search'])) {
    $search = $_GET['search'];
    $stmt = $conn->prepare("SELECT items.*, categories.category_name FROM items 
                            LEFT JOIN categories ON items.category_id = categories.id 
                            WHERE item_name LIKE ?");
    $searchTerm = "%$search%";
    $stmt->bind_param("s", $searchTerm);
} else {
    $stmt = $conn->prepare("SELECT items.*, categories.category_name FROM items 
                            LEFT JOIN categories ON items.category_id = categories.id");
}

$stmt->execute();
$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Inventory Items</title>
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
<div class="login1">
    <h2>Inventory Item List</h2>

<!-- 🔍 Search Bar -->
<div class="search-bar">
    <form method="get" action="">
        <input type="text" name="search" placeholder="Search by item name, category" value="<?php echo htmlspecialchars($search); ?>">
        <input type="submit" value="Search">
    </form>
</div>

 <button type="submit" id='download' class="print">Print</button>


<!-- 📋 Inventory Table -->
    <table border="1" cellpadding="15"  id="inventory">
        <thead>
 <tr>
    <th>Item ID</th>
    <th>Item Name</th>
    <th>Serial No</th>
    <th>Date of Purchase</th>
    <th>Purchase Price</th>
    <th>Quantity</th>
    <th>In Use / Not In Use</th>
    <th>Location</th>
    <th>Remarks</th>
    <th>Category</th>
    <th>Action</th>
</tr>
</thead>

<tbody>
        <?php while ($row = $result->fetch_assoc()) { ?>
        <tr>
        <td><?= $row['item_id'] ?></td>
        <td><?= $row['item_name'] ?></td>
        <td><?= $row['serial_no'] ?></td>
        <td><?= $row['purchase_date'] ?></td>
        <td><?= $row['purchase_price'] ?></td>
        <td><?= $row['quantity'] ?></td>
        <td><?= $row['use_status'] ?></td>
        <td><?= $row['location'] ?></td>
        <td><?= $row['remarks'] ?></td>
        <td><?= $row['category_name'] ?></td>
        <td>
          <a href="update_item.php?id=<?= $row['item_id'] ?>">Edit</a> 
        </td>
        </tr>
        <?php } ?>
                       </tbody></table></div>

    

        <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf-autotable/3.5.28/jspdf.plugin.autotable.min.js"></script>
    <script>
    document.addEventListener("DOMContentLoaded", () => {
        const { jsPDF } = window.jspdf;

        document.getElementById("download").addEventListener("click", () => {
            const pdf = new jsPDF({ orientation: "landscape" });
            const table = document.getElementById("inventory");

            const headers = [];
            const rows = [];

            table.querySelectorAll("thead th").forEach(th =>
                headers.push(th.innerText)
            );
            

            table.querySelectorAll("tbody tr").forEach(tr => {
                const row = [];
                tr.querySelectorAll("td").forEach(td => row.push(td.innerText));
                rows.push(row);
            });

            pdf.autoTable({
                head: [headers],
                body: rows,
                styles: {
                    fontSize: 8,
                    cellPadding: 2,
                    overflow: 'linebreak'
                }
            });

            pdf.save("inventory-List.pdf");
        });
    });
      </script>
</body>
</html>