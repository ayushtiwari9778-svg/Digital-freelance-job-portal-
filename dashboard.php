<?php
session_start();
require_once __DIR__ . "/config/database.php";
if (empty($_SESSION["user_id"])) { header("Location: login.php"); exit; }
function e($v) { return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8'); }
$isClient = $_SESSION["user_type"] === "client";
if ($isClient) {
    $stmt = $pdo->prepare("SELECT j.*, (SELECT COUNT(*) FROM applications a WHERE a.job_id=j.id) AS application_count FROM jobs j WHERE j.client_id=? ORDER BY j.created_at DESC");
    $stmt->execute([$_SESSION["user_id"]]); $items = $stmt->fetchAll();
} else {
    $stmt = $pdo->prepare("SELECT a.applied_at, j.id AS job_id, j.title, j.budget, j.category, j.status FROM applications a JOIN jobs j ON a.job_id=j.id WHERE a.freelancer_id=? ORDER BY a.applied_at DESC");
    $stmt->execute([$_SESSION["user_id"]]); $items = $stmt->fetchAll();
}
?>
<!DOCTYPE html><html lang="en"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0"><title>Dashboard | SkillLink</title><link rel="stylesheet" href="css/style.css"></head><body>
<header class="site-header"><nav class="nav container"><a class="brand" href="index.php"><span class="brand-mark">S</span> SkillLink</a><button class="menu-toggle" aria-label="Toggle navigation" aria-expanded="false">☰</button><div class="nav-links"><a href="index.php">Home</a><a href="jobs.php">Find Jobs</a><a class="active" href="dashboard.php">Dashboard</a><a href="logout.php">Logout</a></div></nav></header>
<main class="container page-section"><div class="page-heading"><div><span class="eyebrow">YOUR WORKSPACE</span><h1>Hello, <?= e($_SESSION["name"]) ?>!</h1><p class="muted"><?= $isClient ? "Manage the jobs you have posted and review applications." : "Explore opportunities and keep track of your applications." ?></p></div>
<?php if ($isClient): ?><a class="btn btn-primary" href="post_job.php">＋ Post a Job</a><?php else: ?><a class="btn btn-primary" href="jobs.php">Find Jobs</a><?php endif; ?></div>
<div class="dashboard-panel"><div class="panel-heading"><h2><?= $isClient ? "Your posted jobs" : "Your applied jobs" ?></h2><span class="tag"><?= count($items) ?> total</span></div>
<?php if (!$items): ?><div class="empty-state"><?= $isClient ? "You have not posted a job yet." : "You have not applied to any jobs yet." ?></div>
<?php else: ?><div class="table-wrap"><table><thead><tr><th>Job</th><th>Category</th><th>Budget</th><th><?= $isClient ? "Applications" : "Status" ?></th></tr></thead><tbody>
<?php foreach ($items as $item): ?><tr><td><strong><?= e($item["title"]) ?></strong></td><td><?= e($item["category"]) ?></td><td>₹<?= e(number_format((float)$item["budget"], 2)) ?></td><td><?php if ($isClient): ?><a class="text-link" href="applications.php?job_id=<?= (int)$item["id"] ?>"><?= (int)$item["application_count"] ?> view</a><?php else: ?><span class="tag"><?= e(ucfirst($item["status"])) ?></span><?php endif; ?></td></tr><?php endforeach; ?>
</tbody></table></div><?php endif; ?></div></main><footer class="footer"><div class="container footer-inner"><span>SkillLink · Digital Freelance Job Portal</span><a href="logout.php">Logout</a></div></footer><script src="js/script.js"></script></body></html>
