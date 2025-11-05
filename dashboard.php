<?php
session_start();
if (!isset($_SESSION["username"])) {
    header("Location: index.php");
    exit();
}
$username = $_SESSION["username"];
?>

<!DOCTYPE html>
<html>
<head>
    <title>Dashboard</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header>
        <div class="hi">Hi, <?= htmlspecialchars($username) ?></div>
        <h2>Dashboard</h2>
    </header>

    <nav>
        <a href="dashboard.php">Dashboard</a>
        <a href="makanan.php">Makanan Khas</a>
        <a href="logout.php">Keluar</a>
    </nav>

    <main>
        <h3>Anda telah berhasil login</h3>
        <p>Selamat datang, <?= htmlspecialchars($username) ?>!</p>
    </main>

    <footer>
        <h4>FOOTER</h4>
    </footer>
</body>
</html>
