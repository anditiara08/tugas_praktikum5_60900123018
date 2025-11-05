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
    <title>Makanan Khas</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header>
        <div class="hi">Hi, <?= htmlspecialchars($username) ?></div>
        <h2>Makanan Khas</h2>
    </header>

    <nav>
        <a href="dashboard.php">Dashboard</a>
        <a href="makanan.php">Makanan Khas</a>
        <a href="logout.php">Keluar</a>
    </nav>

    <main>
        <h3>Daftar Makanan Khas Indonesia</h3>
        <ul>
            <li>Rendang - Sumatera Barat</li>
            <li>Pempek - Palembang</li>
            <li>Gudeg - Yogyakarta</li>
            <li>Sate Madura - Jawa Timur</li>
            <li>Tinutuan - Manado</li>
        </ul>
    </main>

    <footer>
        <h4>FOOTER</h4>
    </footer>
</body>
</html>
