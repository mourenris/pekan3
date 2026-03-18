<?php
session_start();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if ($_POST['username'] == $_SESSION['user']['username'] &&
        $_POST['password'] == $_SESSION['user']['password']) {
        
        $_SESSION['login'] = true;
        header("Location: dashboard.php");
    } else {
        echo "Login gagal.";
    }
}
?>

<form method="POST">
    <h2>Login</h2>
    Username: <input type="text" name="username"><br>
    Password: <input type="password" name="password"><br>
    <button type="submit">Login</button>
</form>