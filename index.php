<?php
session_start();
include 'db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST['username'];
    $password = $_POST['password'];

    $sql = "SELECT * FROM users WHERE username='$username' AND password='$password'";
    $result = $conn->query($sql);

    if ($result->num_rows == 1) {
        $_SESSION['username'] = $username;
        header("Location: dashboard.php");
    } else {?>
        <div id="successMessage" class="alert">
       <h3>  Invalid Login!</h3>
    </div>
   <?php }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Login - ATI Inventory</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="login">
        <h2>ATI Inventory Managment System</h2>
        <?php if (isset($error)) echo "<p class='error'>$error</p>"; ?>
        <form method="post">
            <input type="text" name="username" placeholder="Username" required><br><br>
            <input type="password" name="password" placeholder="Password" required><br><br>
            <button type="submit">Login</button>
        </form>
    </div>
</body>
</html>