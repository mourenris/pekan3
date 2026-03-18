<?php
session_start();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $_SESSION['user'] = [
        'username' => $_POST['username'],
        'password' => $_POST['password']
    ];
    echo "Registrasi berhasil. <a href='login.php'>Login sini</a>";
}
?>

<form method="POST">
    <h2>Register</h2>
    Username: <input type="text" name="username"><br>
    Password: <input type="password" name="password"><br>
    <button type="submit">Daftar</button>
</form>