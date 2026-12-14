<?php
session_start(); require_once __DIR__ . "/config/database.php";
if (empty($_SESSION["user_id"]) || $_SESSION["user_type"] !== "client") { header("Location: login.php"); exit; }
$jobId = filter_input(INPUT_GET, "job_id", FILTER_VALIDATE_INT);
if (!$jobId) { header("Location: dashboard.php"); exit; }
$owner = $pdo->prepare("SELECT title FROM jobs WHERE id=? AND client_id=?");
$owner->execute([$jobId, $_SESSION["user_id"]]); $job = $owner->fetch();
if (!$job) { http_response_code(404); exit("Job not found."); }
$stmt = $pdo->prepare("SELECT u.name, u.email, a.applied_at FROM applications a JOIN users u ON a.freelancer_id=u.id WHERE a.job_id=? ORDER BY a.applied_at DESC");
$stmt->execute([$jobId]); $applicants = $stmt->fetchAll();
function e($v) { return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8'); }
?>
<!DOCTYPE html><html lang="en"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0"><title>Applications | SkillLink</title><link rel="stylesheet" href="css/style.css"></head><body><header class="site-header"><nav class="nav container"><a class="brand" href="index.php"><span class="brand-mark">S</span> SkillLink</a><div class="nav-links"><a href="dashboard.php">Dashboard</a><a href="logout.php">Logout</a></div></nav></header><main class="container page-section"><div class="page-heading"><div><span class="eyebrow">JOB APPLICATIONS</span><h1><?= e($job["title"]) ?></h1><p class="muted">Freelancers who applied for this job.</p></div></div><div class="dashboard-panel"><?php if (!$applicants): ?><div class="empty-state">No applications received yet.</div><?php else: ?><div class="table-wrap"><table><thead><tr><th>Freelancer</th><th>Email</th><th>Applied on</th></tr></thead><tbody><?php foreach ($applicants as $a): ?><tr><td><?= e($a["name"]) ?></td><td><?= e($a["email"]) ?></td><td><?= e(date("d M Y", strtotime($a["applied_at"]))) ?></td></tr><?php endforeach; ?></tbody></table></div><?php endif; ?></div><p><a class="text-link" href="dashboard.php">← Back to dashboard</a></p></main><script src="js/script.js"></script></body></html>
