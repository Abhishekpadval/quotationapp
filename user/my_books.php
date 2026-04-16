<?php
require_once __DIR__ . '/../includes/auth.php';
requireLogin('student');
$pdo = getPDO();
$user = currentUser();

$stmt = $pdo->prepare("SELECT t.*, b.title, b.author FROM transactions t JOIN books b ON t.book_id=b.id WHERE t.user_id=:user_id ORDER BY t.id DESC");
$stmt->execute(['user_id' => $user['id']]);
$transactions = $stmt->fetchAll();

require_once __DIR__ . '/../includes/header.php';
?>
<h2>My Issued Books</h2>
<section class="card">
    <table>
        <thead><tr><th>Book</th><th>Author</th><th>Issue Date</th><th>Due Date</th><th>Returned</th><th>Status</th><th>Fine (₹)</th></tr></thead>
        <tbody>
        <?php foreach ($transactions as $t): ?>
            <tr>
                <td><?= sanitize($t['title']); ?></td>
                <td><?= sanitize($t['author']); ?></td>
                <td><?= sanitize($t['issue_date']); ?></td>
                <td><?= sanitize($t['return_date']); ?></td>
                <td><?= sanitize($t['actual_return_date'] ?? '-'); ?></td>
                <td><?= sanitize($t['status']); ?></td>
                <td><?= number_format((float)$t['fine'], 2); ?></td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</section>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
