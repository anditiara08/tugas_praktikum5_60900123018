<?php
session_start();

$users = [
    "Admin" => "pass@admiN1",
    "Anita" => "pass@anitA2",
    "Sapta" => "pass@saptA3",
    "Dimas" => "pass@dimaS4" 
];

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = trim($_POST["username"]);
    $password = trim($_POST["password"]);

    if (isset($users[$username])) {
        if ($users[$username] === $password) {
            $_SESSION["username"] = $username;
            header("Location: dashboard.php");
            exit();
        } else {
            $message = "Password yang dimasukkan salah";
        }
    } else {
        $message = "Username tidak terdaftar";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Login</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header>
        <h2>HEADER</h2>
    </header>

    <main>
        <div class="login-box">
            <h3>Login</h3>
            <form method="POST">
                <label>Username</label><br>
                <input type="text" name="username" required><br>
                <label>Password</label><br>
                <input type="password" name="password" required><br><br>
                <input type="submit" value="Login">
            </form>
            <?php if ($message) echo "<p class='error'>$message</p>"; ?>
        </div>
    </main>

    <footer>
        <h4>FOOTER</h4>
    </footer>
</body>
</html>
