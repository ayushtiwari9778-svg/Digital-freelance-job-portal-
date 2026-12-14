<?php
session_start();
require_once __DIR__ . "/config/database.php";
$error = "";
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $name = trim($_POST["name"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $password = $_POST["password"] ?? "";
    $type = $_POST["user_type"] ?? "";
    if ($name === "" || !filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($password) < 8 || !in_array($type, ["freelancer", "client"], true)) {
        $error = "Enter valid details. Password must contain at least 8 characters.";
    } else {
        $check = $pdo->prepare("SELECT id FROM users WHERE email = ?");
        $check->execute([$email]);
        if ($check->fetch()) {
            $error = "This email is already registered.";
        } else {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $insert = $pdo->prepare("INSERT INTO users (name, email, password, user_type) VALUES (?, ?, ?, ?)");
            $insert->execute([$name, $email, $hash, $type]);
            session_regenerate_id(true);
            $_SESSION["user_id"] = (int)$pdo->lastInsertId();
            $_SESSION["name"] = $name;
            $_SESSION["user_type"] = $type;
            header("Location: dashboard.php"); exit;
        }
    }
}
$selectedType = $_GET["type"] ?? "freelancer";
if (!in_array($selectedType, ["freelancer", "client"], true)) $selectedType = "freelancer";
?>
<!DOCTYPE html><html lang="en"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0"><title>Register | SkillLink</title><link rel="stylesheet" href="css/style.css"></head><body>
<header class="site-header"><nav class="nav container"><a class="brand" href="index.php"><span class="brand-mark">S</span> SkillLink</a><div class="nav-links"><a href="index.php">Home</a><a href="jobs.php">Find Jobs</a><a href="login.php">Login</a></div></nav></header>
<main class="auth-wrap"><section class="auth-card"><span class="eyebrow">CREATE AN ACCOUNT</span><h1>Join SkillLink</h1><p class="muted">Create your account to get started.</p>
<?php if ($error): ?><div class="alert"><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></div><?php endif; ?>
<form method="post" class="form-stack">
<label>Full name<input type="text" name="name" required maxlength="100" value="<?= htmlspecialchars($_POST['name'] ?? '', ENT_QUOTES, 'UTF-8') ?>"></label>
<label>Email address<input type="email" name="email" required maxlength="190" value="<?= htmlspecialchars($_POST['email'] ?? '', ENT_QUOTES, 'UTF-8') ?>"></label>
<label>Password<input type="password" name="password" required minlength="8" autocomplete="new-password"><small>Use at least 8 characters.</small></label>
<label>I want to join as<select name="user_type" required><option value="freelancer" <?= $selectedType === 'freelancer' ? 'selected' : '' ?>>Freelancer</option><option value="client" <?= $selectedType === 'client' ? 'selected' : '' ?>>Client</option></select></label>
<button class="btn btn-primary btn-full" type="submit">Create Account</button></form><p class="auth-switch">Already registered? <a href="login.php">Login</a></p></section></main><script src="js/script.js"></script></body></html>
