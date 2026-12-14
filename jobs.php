<?php
session_start(); require_once __DIR__ . "/config/database.php";
function e($v) { return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8'); }
$stmt = $pdo->query("SELECT j.id, j.title, j.description, j.budget, j.category, j.created_at, u.name AS client_name FROM jobs j JOIN users u ON j.client_id=u.id WHERE j.status='open' ORDER BY j.created_at DESC");
$jobs = $stmt->fetchAll();
?>
<!DOCTYPE html><html lang="en"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0"><title>Find Jobs | SkillLink</title><link rel="stylesheet" href="css/style.css"></head><body>
<header class="site-header"><nav class="nav container"><a class="brand" href="index.php"><span class="brand-mark">S</span> SkillLink</a><button class="menu-toggle" aria-label="Toggle navigation" aria-expanded="false">☰</button><div class="nav-links"><a href="index.php">Home</a><a class="active" href="jobs.php">Find Jobs</a><?php if (!empty($_SESSION["user_id"])): ?><a href="dashboard.php">Dashboard</a><a href="logout.php">Logout</a><?php else: ?><a href="login.php">Login</a><a href="register.php">Register</a><?php endif; ?></div></nav></header>
<main class="container page-section"><div class="page-heading"><div><span class="eyebrow">FREELANCE OPPORTUNITIES</span><h1>Find your next job</h1><p class="muted">Browse open projects and apply for the work that interests you.</p></div></div>
<div class="filter-row"><input id="jobSearch" type="search" placeholder="Search by job title or category..." aria-label="Search jobs"><span class="muted"><?= count($jobs) ?> open jobs</span></div>
<div class="job-grid" id="jobGrid"><?php if (!$jobs): ?><div class="empty-state">No open jobs available right now. Please check again later.</div><?php else: foreach ($jobs as $job): ?>
<article class="job-card searchable-job" data-search="<?= e(strtolower($job["title"] . " " . $job["category"])) ?>"><span class="tag"><?= e($job["category"]) ?></span><h3><?= e($job["title"]) ?></h3><p><?= nl2br(e($job["description"])) ?></p><div class="job-meta"><span>Posted by <?= e($job["client_name"]) ?></span><span><?= e(date("d M Y", strtotime($job["created_at"]))) ?></span></div><div class="job-bottom"><b>₹<?= e(number_format((float)$job["budget"], 2)) ?></b>
<?php if (empty($_SESSION["user_id"])): ?><a class="btn btn-small btn-primary" href="login.php">Login to Apply</a>
<?php elseif ($_SESSION["user_type"] === "freelancer"): ?><form method="post" action="apply_job.php" class="inline-form"><input type="hidden" name="job_id" value="<?= (int)$job["id"] ?>"><button class="btn btn-small btn-primary" type="submit">Apply Now</button></form>
<?php else: ?><span class="muted">Client account</span><?php endif; ?></div></article>
<?php endforeach; endif; ?></div><p id="noSearchResults" class="empty-state hidden">No matching jobs found.</p></main><footer class="footer"><div class="container footer-inner"><span>SkillLink · Digital Freelance Job Portal</span><a href="index.php">Back to home</a></div></footer><script src="js/script.js"></script></body></html>
