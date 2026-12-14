<?php
session_start(); require_once __DIR__ . "/config/database.php";
if (empty($_SESSION["user_id"])) { header("Location: login.php"); exit; }
if ($_SESSION["user_type"] !== "freelancer" || $_SERVER["REQUEST_METHOD"] !== "POST") { header("Location: jobs.php"); exit; }
$jobId = filter_input(INPUT_POST, "job_id", FILTER_VALIDATE_INT);
if ($jobId) {
    $check = $pdo->prepare("SELECT id FROM jobs WHERE id=? AND status='open'");
    $check->execute([$jobId]);
    if ($check->fetch()) {
        $insert = $pdo->prepare("INSERT IGNORE INTO applications (job_id, freelancer_id) VALUES (?, ?)");
        $insert->execute([$jobId, $_SESSION["user_id"]]);
    }
}
header("Location: dashboard.php"); exit;
