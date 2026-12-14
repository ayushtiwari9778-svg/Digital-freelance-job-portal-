<?php
session_start();
require_once __DIR__ . "/config/database.php";
$error = "";
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $email = trim($_POST["email"] ?? "");
    $password = $_POST["password"] ?? "";
    $stmt = $pdo->prepare("SELECT id, name, email, password, user_type FROM users WHERE email = ?");
    $stmt->execute([$email]);
    $user = $stmt->fetch();
    if ($user && password_verify($password, $user["password"])) {
        session_regenerate_id(true);
        $_SESSION["user_id"] = (int)$user["id"];
        $_SESSION["name"] = $user["name"];
        $_SESSION["user_type"] = $user["user_type"];
        header("Location: dashboard.php"); exit;
    }
    $error = "Incorrect email or password.";
}
?>
<!DOCTYPE html><html lang="en"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0"><title>Login | SkillLink</title><link rel="stylesheet" href="css/style.css"></head><body>
<header class="site-header"><nav class="nav container"><a class="brand" href="index.php"><span class="brand-mark">S</span> SkillLink</a><div class="nav-links"><a href="index.php">Home</a><a href="jobs.php">Find Jobs</a><a href="register.php">Register</a></div></nav></header>
<main class="auth-wrap"><section class="auth-card"><span class="eyebrow">WELCOME BACK</span><h1>Login to SkillLink</h1><p class="muted">Enter your account details below.</p>
<?php if ($error): ?><div class="alert"><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></div><?php endif; ?>
<form method="post" class="form-stack"><label>Email address<input type="email" name="email" required autocomplete="email"></label><label>Password<input type="password" name="password" required autocomplete="current-password"></label><button class="btn btn-primary btn-full" type="submit">Login</button></form><p class="auth-switch">New to SkillLink? <a href="register.php">Create an account</a></p></section></main><script src="js/script.js"></script></body></html>
