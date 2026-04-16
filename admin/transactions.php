<?php
require_once __DIR__ . '/../includes/auth.php';
requireLogin('admin');
$pdo = getPDO();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'issue') {
    $userId = (int)($_POST['user_id'] ?? 0);
    $bookId = (int)($_POST['book_id'] ?? 0);
    $issueDate = $_POST['issue_date'] ?? date('Y-m-d');
    $dueDate = $_POST['return_date'] ?? date('Y-m-d', strtotime('+14 days'));

    $bookStmt = $pdo->prepare('SELECT available_quantity FROM books WHERE id=:id');
    $bookStmt->execute(['id' => $bookId]);
    $book = $bookStmt->fetch();

    if (!$book || (int)$book['available_quantity'] < 1) {
        setFlash('error', 'Book is not available.');
        redirect('/admin/transactions.php');
    }

    $pdo->beginTransaction();
    try {
        $stmt = $pdo->prepare("INSERT INTO transactions (user_id, book_id, issue_date, return_date, status, fine) VALUES (:user_id, :book_id, :issue_date, :return_date, 'issued', 0)");
        $stmt->execute([
            'user_id' => $userId,
            'book_id' => $bookId,
            'issue_date' => $issueDate,
            'return_date' => $dueDate,
        ]);

        $update = $pdo->prepare('UPDATE books SET available_quantity = available_quantity - 1 WHERE id=:id');
        $update->execute(['id' => $bookId]);

        $pdo->commit();
        setFlash('success', 'Book issued successfully.');
    } catch (Throwable $e) {
        $pdo->rollBack();
        setFlash('error', 'Failed to issue book.');
    }

    redirect('/admin/transactions.php');
}

if (isset($_GET['return'])) {
    $transactionId = (int)$_GET['return'];
    $pdo->beginTransaction();
    try {
        $stmt = $pdo->prepare("SELECT id, book_id, return_date FROM transactions WHERE id=:id AND status='issued'");
        $stmt->execute(['id' => $transactionId]);
        $transaction = $stmt->fetch();

        if ($transaction) {
            $today = date('Y-m-d');
            $fine = calculateFine($transaction['return_date'], $today);

            $updateTx = $pdo->prepare("UPDATE transactions SET status='returned', actual_return_date=:actual_return_date, fine=:fine WHERE id=:id");
            $updateTx->execute([
                'actual_return_date' => $today,
                'fine' => $fine,
                'id' => $transactionId,
            ]);

            $updateBook = $pdo->prepare('UPDATE books SET available_quantity = available_quantity + 1 WHERE id=:id');
            $updateBook->execute(['id' => $transaction['book_id']]);
        }

        $pdo->commit();
        setFlash('success', 'Book returned successfully.');
    } catch (Throwable $e) {
        $pdo->rollBack();
        setFlash('error', 'Failed to return book.');
    }

    redirect('/admin/transactions.php');
}

$students = $pdo->query("SELECT id, name FROM users WHERE role='student' ORDER BY name")->fetchAll();
$books = $pdo->query('SELECT id, title, available_quantity FROM books ORDER BY title')->fetchAll();
$transactions = $pdo->query("SELECT t.*, u.name as student_name, b.title as book_title FROM transactions t JOIN users u ON t.user_id=u.id JOIN books b ON t.book_id=b.id ORDER BY t.id DESC")->fetchAll();

require_once __DIR__ . '/../includes/header.php';
?>
<h2>Issue & Return Books</h2>
<section class="card">
    <h3>Issue Book</h3>
    <form method="POST" class="grid-form">
        <input type="hidden" name="action" value="issue">
        <label>Student</label>
        <select name="user_id" required>
            <option value="">Select student</option>
            <?php foreach ($students as $s): ?>
                <option value="<?= (int)$s['id']; ?>"><?= sanitize($s['name']); ?></option>
            <?php endforeach; ?>
        </select>

        <label>Book</label>
        <select name="book_id" required>
            <option value="">Select book</option>
            <?php foreach ($books as $b): ?>
                <option value="<?= (int)$b['id']; ?>"><?= sanitize($b['title']); ?> (<?= (int)$b['available_quantity']; ?> available)</option>
            <?php endforeach; ?>
        </select>

        <label>Issue Date</label><input type="date" name="issue_date" value="<?= date('Y-m-d'); ?>" required>
        <label>Due Date</label><input type="date" name="return_date" value="<?= date('Y-m-d', strtotime('+14 days')); ?>" required>
        <button type="submit">Issue Book</button>
    </form>
</section>

<section class="card">
    <h3>Transactions</h3>
    <table>
        <thead><tr><th>ID</th><th>Student</th><th>Book</th><th>Issue Date</th><th>Due Date</th><th>Returned</th><th>Status</th><th>Fine (₹)</th><th>Action</th></tr></thead>
        <tbody>
        <?php foreach ($transactions as $t): ?>
            <tr>
                <td><?= (int)$t['id']; ?></td>
                <td><?= sanitize($t['student_name']); ?></td>
                <td><?= sanitize($t['book_title']); ?></td>
                <td><?= sanitize($t['issue_date']); ?></td>
                <td><?= sanitize($t['return_date']); ?></td>
                <td><?= sanitize($t['actual_return_date'] ?? '-'); ?></td>
                <td><?= sanitize($t['status']); ?></td>
                <td><?= number_format((float)$t['fine'], 2); ?></td>
                <td>
                    <?php if ($t['status'] === 'issued'): ?>
                        <a href="<?= url('/admin/transactions.php'); ?>?return=<?= (int)$t['id']; ?>">Mark Return</a>
                    <?php else: ?>--<?php endif; ?>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</section>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
