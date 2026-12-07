<?php
$db = new Database();

$nama = "";
$email = "";
$error = "";
$success = "";

if (isset($_POST["register"])) {
    $nama = trim($_POST["nama"]);
    $email = trim($_POST["email"]);
    $password = $_POST["password"];
    $konfirmasi = $_POST["konfirmasi_password"];

    if ($nama === "" || $email === "" || $password === "") {
        $error = "Semua kolom wajib diisi.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Format email tidak valid.";
    } elseif (strlen($password) < 8) {
        $error = "Password minimal 8 karakter.";
    } elseif ($password !== $konfirmasi) {
        $error = "Konfirmasi password tidak sesuai.";
    } elseif ($db->findUserByEmail($email)) {
        $error = "Email sudah terdaftar.";
    } else {
        $passwordHash = password_hash($password, PASSWORD_DEFAULT);

        if ($db->registerUser($nama, $email, $passwordHash)) {
            $success = "Registrasi berhasil. Silakan login.";
        } else {
            $error = "Registrasi gagal. Silakan coba lagi.";
        }
    }
}
?>

<h2>Register</h2>

<?php if ($error): ?>
    <p style="color:red;"><?= htmlspecialchars($error); ?></p>
<?php endif; ?>

<?php if ($success): ?>
    <p style="color:green;"><?= htmlspecialchars($success); ?></p>
<?php endif; ?>

<form method="post">
    <label>Nama</label><br>
    <input type="text" name="nama"
        value="<?= htmlspecialchars($nama); ?>" required>
    <br><br>

    <label>Email</label><br>
    <input type="email" name="email"
        value="<?= htmlspecialchars($email); ?>" required>
    <br><br>

    <label>Password</label><br>
    <input type="password" name="password" required>
    <br><br>

    <label>Konfirmasi Password</label><br>
    <input type="password" name="konfirmasi_password" required>
    <br><br>

    <button type="submit" name="register">Daftar</button>
</form>

<p>
    Sudah punya akun?
    <a href="/lab10_php_oop/auth/login">Login</a>
</p>