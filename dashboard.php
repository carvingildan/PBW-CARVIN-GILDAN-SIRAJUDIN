<?php
session_start();
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Dashboard</title>
</head>
<body style="background:#111;color:#fff;text-align:center;padding-top:50px">
    <h1>🚘 Selamat Datang, <?php echo $_SESSION['username']; ?></h1>
    <p>Login berhasil</p>
    <a href="logout.php" style="color:red;">Logout</a>
</body>
</html>
