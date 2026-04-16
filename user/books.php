<?php
require_once __DIR__ . '/../includes/auth.php';
requireLogin('student');
$pdo = getPDO();

$search = sanitize($_GET['search'] ?? '');
$query = 'SELECT * FROM books';
$params = [];

if ($search) {
    $query .= ' WHERE title LIKE :search OR author LIKE :search OR category LIKE :search';
    $params['search'] = '%' . $search . '%';
}

$query .= ' ORDER BY title';
$stmt = $pdo->prepare($query);
$stmt->execute($params);
$books = $stmt->fetchAll();

require_once __DIR__ . '/../includes/header.php';
?>
<h2>Search Books</h2>
<section class="card">
    <form method="GET" class="search-row">
        <input type="text" name="search" placeholder="Search by title, author or category" value="<?= sanitize($search); ?>">
        <button type="submit">Search</button>
    </form>
</section>

<section class="card">
    <table>
        <thead><tr><th>ID</th><th>Title</th><th>Author</th><th>Category</th><th>Available</th></tr></thead>
        <tbody>
        <?php foreach ($books as $book): ?>
            <tr>
                <td><?= (int)$book['id']; ?></td>
                <td><?= sanitize($book['title']); ?></td>
                <td><?= sanitize($book['author']); ?></td>
                <td><?= sanitize($book['category']); ?></td>
                <td><?= (int)$book['available_quantity']; ?></td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</section>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
