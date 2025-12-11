<?php
session_start();

// Cek apakah sudah login dan arahkan sesuai role
if (isset($_SESSION['role'])) {
    if ($_SESSION['role'] == 'admin') {
        header("Location: dashboard.php");
        exit;
    } elseif ($_SESSION['role'] == 'user') {
        header("Location: dashboard.php");
        exit;
    }
}
?>

<h2>Login</h2>
<form action="proses_login.php" method="POST">
    <label>Username:</label><br>
    <input type="text" name="username" required><br><br>

    <label>Password:</label><br>
    <input type="password" name="password" required><br><br>

    <input type="submit" value="Login">
</form>
