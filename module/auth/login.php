<?php
$db = new Database();

$error = "";

if (isset($_POST["login"])) {
    $email = trim($_POST["email"]);
    $password = $_POST["password"];

    $user = $db->findUserByEmail($email);

    if ($user && password_verify($password, $user["password_hash"])) {
        session_regenerate_id(true);

        $_SESSION["user"] = [
            "id" => $user["id"],
            "nama" => $user["nama"],
            "email" => $user["email"],
            "role" => $user["role"]
        ];

        header("Location: /lab10_php_oop/dashboard/index");
        exit;
    } else {
        $error = "Email atau password salah.";
    }
}
?>

<h2>Login</h2>

<?php if ($error): ?>
    <p style="color:red;">
        <?= htmlspecialchars($error); ?>
    </p>
<?php endif; ?>

<form method="post">
    <label>Email</label><br>
    <input type="email" name="email" required>
    <br><br>

    <label>Password</label><br>
    <input type="password" name="password" required>
    <br><br>

    <button type="submit" name="login">Login</button>
</form>

<p>
    Belum punya akun?
    <a href="/lab10_php_oop/auth/register">Register</a>
</p>