<?php
require_once __DIR__ . '/../includes/header.php';

if (is_logged_in()) {
    redirect('index.php');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = input('username');
    $password = input('password');

    if ($username === '' || $password === '') {
        set_flash('error', 'Username and password are required.');
        redirect('login.php');
    }

    if (login($username, $password)) {
        set_flash('success', 'Welcome back!');
        redirect('index.php');
    }

    set_flash('error', 'Invalid credentials.');
    redirect('login.php');
}
?>
<div class="login-shell">
    <section class="card login-card">
        <h2>Login</h2>
        <p class="muted">Sign in to manage your inventory.</p>
        <form method="post" class="form-grid">
            <div>
                <label for="username">Username</label>
                <input type="text" id="username" name="username" required>
            </div>
            <div>
                <label for="password">Password</label>
                <input type="password" id="password" name="password" required>
            </div>
            <button class="btn btn-primary" type="submit">Login</button>
        </form>
    </section>
</div>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
