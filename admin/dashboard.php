<?php
require_once __DIR__ . '/../includes/auth.php';
requireLogin('admin');

$pdo = getPDO();
$totalBooks = (int)$pdo->query('SELECT COALESCE(SUM(quantity),0) FROM books')->fetchColumn();
$issuedBooks = (int)$pdo->query("SELECT COUNT(*) FROM transactions WHERE status='issued'")->fetchColumn();
$availableBooks = (int)$pdo->query('SELECT COALESCE(SUM(available_quantity),0) FROM books')->fetchColumn();
$overdueBooks = (int)$pdo->query("SELECT COUNT(*) FROM transactions WHERE status='issued' AND return_date < CURDATE()")->fetchColumn();

require_once __DIR__ . '/../includes/header.php';
?>
<h2>Admin Dashboard</h2>
<div class="stats-grid">
    <div class="card stat"><h3>Total Books</h3><p><?= $totalBooks; ?></p></div>
    <div class="card stat"><h3>Issued Books</h3><p><?= $issuedBooks; ?></p></div>
    <div class="card stat"><h3>Available Books</h3><p><?= $availableBooks; ?></p></div>
    <div class="card stat"><h3>Overdue Books</h3><p><?= $overdueBooks; ?></p></div>
</div>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
