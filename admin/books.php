<?php
require_once __DIR__ . '/../includes/auth.php';
requireLogin('admin');

$pdo = getPDO();

if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $stmt = $pdo->prepare('DELETE FROM books WHERE id = :id');
    $stmt->execute(['id' => $id]);
    setFlash('success', 'Book deleted successfully.');
    redirect('/admin/books.php');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = (int)($_POST['id'] ?? 0);
    $title = sanitize($_POST['title'] ?? '');
    $author = sanitize($_POST['author'] ?? '');
    $category = sanitize($_POST['category'] ?? '');
    $quantity = (int)($_POST['quantity'] ?? 0);

    if (!$title || !$author || !$category || $quantity < 1) {
        setFlash('error', 'Please provide valid book details.');
        redirect('/admin/books.php');
    }

    if ($id > 0) {
        $stmt = $pdo->prepare('UPDATE books SET title=:title, author=:author, category=:category, quantity=:quantity, available_quantity = GREATEST(0, available_quantity + (:quantity - quantity)) WHERE id=:id');
        $stmt->execute([
            'title' => $title,
            'author' => $author,
            'category' => $category,
            'quantity' => $quantity,
            'id' => $id,
        ]);
        setFlash('success', 'Book updated successfully.');
    } else {
        $stmt = $pdo->prepare('INSERT INTO books (title, author, category, quantity, available_quantity) VALUES (:title, :author, :category, :quantity, :available_quantity)');
        $stmt->execute([
            'title' => $title,
            'author' => $author,
            'category' => $category,
            'quantity' => $quantity,
            'available_quantity' => $quantity,
        ]);
        setFlash('success', 'Book added successfully.');
    }

    redirect('/admin/books.php');
}

$editBook = null;
if (isset($_GET['edit'])) {
    $stmt = $pdo->prepare('SELECT * FROM books WHERE id = :id');
    $stmt->execute(['id' => (int)$_GET['edit']]);
    $editBook = $stmt->fetch();
}

$books = $pdo->query('SELECT * FROM books ORDER BY id DESC')->fetchAll();
require_once __DIR__ . '/../includes/header.php';
?>
<h2>Book Management</h2>
<section class="card">
    <h3><?= $editBook ? 'Edit Book' : 'Add Book'; ?></h3>
    <form method="POST" class="grid-form">
        <input type="hidden" name="id" value="<?= (int)($editBook['id'] ?? 0); ?>">
        <label>Title</label><input type="text" name="title" required value="<?= sanitize($editBook['title'] ?? ''); ?>">
        <label>Author</label><input type="text" name="author" required value="<?= sanitize($editBook['author'] ?? ''); ?>">
        <label>Category</label><input type="text" name="category" required value="<?= sanitize($editBook['category'] ?? ''); ?>">
        <label>Quantity</label><input type="number" min="1" name="quantity" required value="<?= (int)($editBook['quantity'] ?? 1); ?>">
        <button type="submit"><?= $editBook ? 'Update' : 'Add'; ?> Book</button>
    </form>
</section>

<section class="card">
    <h3>Books</h3>
    <table>
        <thead><tr><th>ID</th><th>Title</th><th>Author</th><th>Category</th><th>Qty</th><th>Available</th><th>Actions</th></tr></thead>
        <tbody>
        <?php foreach ($books as $book): ?>
            <tr>
                <td><?= (int)$book['id']; ?></td>
                <td><?= sanitize($book['title']); ?></td>
                <td><?= sanitize($book['author']); ?></td>
                <td><?= sanitize($book['category']); ?></td>
                <td><?= (int)$book['quantity']; ?></td>
                <td><?= (int)$book['available_quantity']; ?></td>
                <td>
                    <a href="<?= url('/admin/books.php'); ?>?edit=<?= (int)$book['id']; ?>">Edit</a> |
                    <a href="<?= url('/admin/books.php'); ?>?delete=<?= (int)$book['id']; ?>" onclick="return confirm('Delete this book?')">Delete</a>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</section>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
