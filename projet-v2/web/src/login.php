<?php
session_start();
$error = "";
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $mysqli = new mysqli('db','root','rootpass','acmecorp');
    $email = $_POST['email'];
    $pass  = $_POST['password'];
    $query = "SELECT * FROM users WHERE email='$email' AND password='$pass'";
    $res = $mysqli->query($query);
    if ($res && $res->num_rows > 0) {
        $row = $res->fetch_assoc();
        $_SESSION['role']  = $row['role'];
        $_SESSION['email'] = $row['email'];
        header('Location: admin.php');
        exit;
    } else {
        $error = "Invalid email or password";
    }
}
?>
<h2>ACME-BE Portail</h2>
<form method="post">
Email: <input name="email"><br>
Mot de passe: <input name="password" type="password"><br>
<button>Connexion</button>
</form>
<p><?= htmlspecialchars($error) ?></p>
