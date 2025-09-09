<?php
//include 'db.php';
//$id = $_GET['id'];
//$conn->query("DELETE FROM items WHERE id=$id");
//header("Location: view_items.php");
?>

<?php
include 'db.php';

if (!isset($_GET['id']) || empty($_GET['id'])) {
    die("Error: No ID specified for deletion.");
}

$id = intval($_GET['id']); // sanitize input

// Use prepared statement for safety
$stmt = $conn->prepare("DELETE FROM items WHERE item_id = ?");
$stmt->bind_param("i", $item_id);

if ($stmt->execute()) {
    header("Location: view_items.php");
    exit;
} else {
    echo "Error deleting record: " . $stmt->error;
}
?>