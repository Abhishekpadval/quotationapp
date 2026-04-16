<?php
require_once __DIR__ . '/../includes/auth.php';
requireLogin('admin');
$pdo = getPDO();

if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $stmt = $pdo->prepare("DELETE FROM users WHERE id=:id AND role='student'");
    $stmt->execute(['id' => $id]);
    setFlash('success', 'Student removed successfully.');
    redirect('/admin/users.php');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = sanitize($_POST['name'] ?? '');
    $email = filter_input(INPUT_POST, 'email', FILTER_VALIDATE_EMAIL);
    $password = $_POST['password'] ?? '';

    if (!$name || !$email || strlen($password) < 6) {
        setFlash('error', 'Provide valid details. Password must be at least 6 characters.');
        redirect('/admin/users.php');
    }

    try {
        $stmt = $pdo->prepare("INSERT INTO users (name, email, password, role) VALUES (:name, :email, :password, 'student')");
        $stmt->execute([
            'name' => $name,
            'email' => $email,
            'password' => password_hash($password, PASSWORD_DEFAULT),
        ]);
        setFlash('success', 'Student added successfully.');
    } catch (PDOException $e) {
        setFlash('error', 'Could not add student. Email may already exist.');
    }

    redirect('/admin/users.php');
}

$users = $pdo->query('SELECT id, name, email, role, created_at FROM users ORDER BY id DESC')->fetchAll();
require_once __DIR__ . '/../includes/header.php';
?>
<h2>User Management</h2>
<section class="card">
    <h3>Add Student</h3>
    <form method="POST" class="grid-form">
        <label>Name</label><input type="text" name="name" required>
        <label>Email</label><input type="email" name="email" required>
        <label>Password</label><input type="password" name="password" required minlength="6">
        <button type="submit">Add Student</button>
    </form>
</section>

<section class="card">
    <h3>Registered Users</h3>
    <table>
        <thead><tr><th>ID</th><th>Name</th><th>Email</th><th>Role</th><th>Created</th><th>Action</th></tr></thead>
        <tbody>
        <?php foreach ($users as $u): ?>
            <tr>
                <td><?= (int)$u['id']; ?></td>
                <td><?= sanitize($u['name']); ?></td>
                <td><?= sanitize($u['email']); ?></td>
                <td><?= sanitize($u['role']); ?></td>
                <td><?= sanitize($u['created_at']); ?></td>
                <td>
                    <?php if ($u['role'] === 'student'): ?>
                    <a href="<?= url('/admin/users.php'); ?>?delete=<?= (int)$u['id']; ?>" onclick="return confirm('Remove student?')">Remove</a>
                    <?php else: ?>--<?php endif; ?>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</section>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
