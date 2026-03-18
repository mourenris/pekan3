<?php
session_start();

// Cek apakah sudah login
if (!isset($_SESSION['login'])) {
    header("Location: login.php");
    exit;
}

// Proses CREATE (tambah data)
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $_SESSION['data'][] = $_POST['nama'];
}
?>

<h2>Dashboard</h2>

<form method="POST">
    Input Data: <input type="text" name="nama" required>
    <button type="submit">Tambah</button>
</form>

<h3>Data:</h3>
<ul>
<?php
// READ (tampilkan data)
if (isset($_SESSION['data'])) {
    foreach ($_SESSION['data'] as $d) {
        echo "<li>$d</li>";
    }
} else {
    echo "<li>Belum ada data</li>";
}
?>
</ul>