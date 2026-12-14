<?php
session_start();
require_once __DIR__ . "/config/database.php";
$stmt = $pdo->query("SELECT id, title, description, budget, category FROM jobs ORDER BY created_at DESC LIMIT 3");
$recentJobs = $stmt->fetchAll();
function e($value) { return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8'); }
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>SkillLink | Digital Freelance Job Portal</title><link rel="stylesheet" href="css/style.css">
</head>
<body>
<header class="site-header"><nav class="nav container">
  <a class="brand" href="index.php"><span class="brand-mark">S</span> SkillLink</a>
  <button class="menu-toggle" aria-label="Toggle navigation" aria-expanded="false">☰</button>
  <div class="nav-links"><a class="active" href="index.php">Home</a><a href="jobs.php">Find Jobs</a>
  <?php if (!empty($_SESSION['user_id'])): ?><a href="dashboard.php">Dashboard</a><a href="logout.php">Logout</a>
  <?php else: ?><a href="login.php">Login</a><a class="nav-cta" href="register.php">Join Now</a><?php endif; ?></div>
</nav></header>
<main>
<section class="hero"><div class="container hero-grid">
  <div><span class="eyebrow">WORK SMART. GROW TOGETHER.</span><h1>Find the right work.<br><span>Build your future.</span></h1>
  <p class="hero-copy">SkillLink connects talented freelancers with clients who need great work done. Discover opportunities or find the skills your project needs.</p>
  <div class="hero-actions"><a class="btn btn-primary" href="jobs.php">Find Jobs</a><a class="btn btn-outline" href="register.php?type=client">Hire Freelancers</a></div>
  <p class="small-note">A simple place to connect, collaborate and create.</p></div>
  <div class="hero-art"><div class="art-card card-one"><span class="art-icon">✦</span><b>Find opportunities</b><small>Explore freelance projects</small></div>
  <div class="art-card card-two"><span class="art-icon purple">✓</span><b>Work together</b><small>Turn ideas into results</small></div>
  <div class="art-orb"></div><div class="art-dots">····<br>····<br>····</div></div>
</div></section>
<section class="section container"><div class="section-heading"><div><span class="eyebrow">GET STARTED</span><h2>One portal, two possibilities</h2></div></div>
<div class="feature-grid"><article class="feature-card"><div class="feature-icon blue">⌕</div><h3>For Freelancers</h3><p>Browse projects, find work that matches your skills and apply directly.</p><a href="register.php?type=freelancer" class="text-link">Join as a freelancer →</a></article>
<article class="feature-card"><div class="feature-icon lavender">＋</div><h3>For Clients</h3><p>Share your project requirements and connect with interested freelancers.</p><a href="register.php?type=client" class="text-link">Hire for a project →</a></article></div></section>
<section class="section section-soft"><div class="container"><div class="section-heading"><div><span class="eyebrow">LATEST OPPORTUNITIES</span><h2>Recently posted jobs</h2></div><a class="text-link" href="jobs.php">View all jobs →</a></div>
<div class="job-grid">
<?php if ($recentJobs): foreach ($recentJobs as $job): ?>
<article class="job-card"><span class="tag"><?= e($job['category']) ?></span><h3><?= e($job['title']) ?></h3><p><?= e(mb_strimwidth($job['description'], 0, 115, '…')) ?></p><div class="job-bottom"><b>₹<?= e(number_format((float)$job['budget'], 2)) ?></b><a href="jobs.php">View job →</a></div></article>
<?php endforeach; else: ?><div class="empty-state">No jobs have been posted yet. Create an account and post the first opportunity.</div><?php endif; ?>
</div></div></section>
</main>
<footer class="footer"><div class="container footer-inner"><a class="brand" href="index.php"><span class="brand-mark">S</span> SkillLink</a><span>© <?= date('Y') ?> SkillLink · Digital Freelance Job Portal</span></div></footer>
<script src="js/script.js"></script></body></html>
