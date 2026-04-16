<?php
require_once __DIR__ . '/includes/auth.php';

if (currentUser()) {
    $user = currentUser();
    redirect($user['role'] === 'admin' ? '/admin/dashboard.php' : '/user/dashboard.php');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = filter_input(INPUT_POST, 'email', FILTER_VALIDATE_EMAIL);
    $password = $_POST['password'] ?? '';

    if (!$email || !$password) {
        setFlash('error', 'Please enter valid email and password.');
        redirect('/index.php');
    }

    if (login($email, $password)) {
        $user = currentUser();
        redirect($user['role'] === 'admin' ? '/admin/dashboard.php' : '/user/dashboard.php');
    }

    setFlash('error', 'Invalid credentials.');
    redirect('/index.php');
}

require_once __DIR__ . '/includes/header.php';
?>
<section class="card narrow">
    <h2>Login</h2>
    <form method="POST">
        <label>Email</label>
        <input type="email" name="email" required>

        <label>Password</label>
        <input type="password" name="password" required>

        <button type="submit">Login</button>
    </form>
    <p class="hint">Default admin: admin@library.local / admin123</p>
</section>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
