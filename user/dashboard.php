<?php
require_once __DIR__ . '/../includes/auth.php';
requireLogin('student');
$pdo = getPDO();
$user = currentUser();

$stmt = $pdo->prepare("SELECT COUNT(*) FROM transactions WHERE user_id=:user_id AND status='issued'");
$stmt->execute(['user_id' => $user['id']]);
$totalIssued = (int)$stmt->fetchColumn();

$stmt = $pdo->prepare("SELECT COUNT(*) FROM transactions WHERE user_id=:user_id AND status='issued' AND return_date < CURDATE()");
$stmt->execute(['user_id' => $user['id']]);
$overdue = (int)$stmt->fetchColumn();

$stmt = $pdo->prepare("SELECT COALESCE(SUM(fine),0) FROM transactions WHERE user_id=:user_id AND status='returned'");
$stmt->execute(['user_id' => $user['id']]);
$totalFine = (float)$stmt->fetchColumn();

require_once __DIR__ . '/../includes/header.php';
?>
<h2>Student Dashboard</h2>
<div class="stats-grid">
    <div class="card stat"><h3>Books Issued</h3><p><?= $totalIssued; ?></p></div>
    <div class="card stat"><h3>Overdue Books</h3><p><?= $overdue; ?></p></div>
    <div class="card stat"><h3>Total Fine Paid (₹)</h3><p><?= number_format($totalFine, 2); ?></p></div>
</div>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
