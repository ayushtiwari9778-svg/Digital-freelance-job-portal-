<?php
session_start(); require_once __DIR__ . "/config/database.php";
if (empty($_SESSION["user_id"])) { header("Location: login.php"); exit; }
if ($_SESSION["user_type"] !== "client") { header("Location: dashboard.php"); exit; }
$error = "";
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $title = trim($_POST["title"] ?? "");
    $description = trim($_POST["description"] ?? "");
    $budget = filter_var($_POST["budget"] ?? "", FILTER_VALIDATE_FLOAT);
    $category = trim($_POST["category"] ?? "");
    if ($title === "" || strlen($title) > 150 || $description === "" || strlen($description) > 5000 || $budget === false || $budget <= 0 || $category === "") {
        $error = "Please complete every field with a valid budget.";
    } else {
        $stmt = $pdo->prepare("INSERT INTO jobs (client_id, title, description, budget, category) VALUES (?, ?, ?, ?, ?)");
        $stmt->execute([$_SESSION["user_id"], $title, $description, $budget, $category]);
        header("Location: dashboard.php?posted=1"); exit;
    }
}
?>
<!DOCTYPE html><html lang="en"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0"><title>Post a Job | SkillLink</title><link rel="stylesheet" href="css/style.css"></head><body>
<header class="site-header"><nav class="nav container"><a class="brand" href="index.php"><span class="brand-mark">S</span> SkillLink</a><div class="nav-links"><a href="index.php">Home</a><a href="jobs.php">Find Jobs</a><a href="dashboard.php">Dashboard</a><a href="logout.php">Logout</a></div></nav></header>
<main class="auth-wrap"><section class="auth-card wide-card"><span class="eyebrow">SHARE AN OPPORTUNITY</span><h1>Post a new job</h1><p class="muted">Describe the work and let freelancers find your project.</p><?php if ($error): ?><div class="alert"><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></div><?php endif; ?>
<form method="post" class="form-stack"><label>Job title<input name="title" maxlength="150" required value="<?= htmlspecialchars($_POST['title'] ?? '', ENT_QUOTES, 'UTF-8') ?>"></label><label>Job description<textarea name="description" rows="5" maxlength="5000" required><?= htmlspecialchars($_POST['description'] ?? '', ENT_QUOTES, 'UTF-8') ?></textarea></label><label>Budget (INR)<input type="number" name="budget" min="1" step="0.01" required value="<?= htmlspecialchars($_POST['budget'] ?? '', ENT_QUOTES, 'UTF-8') ?>"></label><label>Category<select name="category" required><option value="">Choose a category</option><?php foreach (["Web Development","Graphic Design","Content Writing","Digital Marketing","Data Entry","Other"] as $cat): ?><option value="<?= $cat ?>" <?= (($_POST['category'] ?? '') === $cat) ? 'selected' : '' ?>><?= $cat ?></option><?php endforeach; ?></select></label><button class="btn btn-primary btn-full" type="submit">Publish Job</button></form></section></main><script src="js/script.js"></script></body></html>
