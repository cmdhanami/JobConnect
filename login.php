<?php
$pageTitle = 'Login';
require_once 'includes/header.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $email = sanitize($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    // check empty fields
    if (!$email || !$password) {
        flash('error', 'Please enter both email and password.');
        redirect('login.php');
    }

    // get user from DB
    $stmt = $pdo->prepare('SELECT * FROM users WHERE email = ?');
    $stmt->execute([$email]);
    $user = $stmt->fetch();

    // check login
    if ($user && $password === $user['password']) {

        // remove password before storing session
        unset($user['password']);

        $_SESSION['user'] = $user;

        flash('success', 'Login successful. Welcome back!');

        // role redirect
 if ($user['role'] === 'jobseeker') {
    header('Location: /pages/jobseeker/dashboard.php');
    exit;
} elseif ($user['role'] === 'employer') {
    header('Location: /pages/employer/dashboard.php');
    exit;
} elseif ($user['role'] === 'admin') {
    header('Location: /pages/admin/dashboard.php');
    exit;
} else {
    header('Location: /index.php');
    exit;
}
    } else {
    flash('error', 'Invalid email or password.');
    redirect('login.php');
    exit;
}
}
?>

<div class="py-5">
    <div class="row justify-content-center">
        <div class="col-lg-5">
            <div class="card shadow-sm border-0 rounded-4">
                <div class="card-body p-5">

                    <h1 class="h4 mb-4">Login to JobConnect</h1>

                    <?php if ($msg = flash('error')): ?>
                        <div class="alert alert-danger">
                            <?= $msg ?>
                        </div>
                    <?php endif; ?>

                    <?php if ($msg = flash('success')): ?>
                        <div class="alert alert-success">
                            <?= $msg ?>
                        </div>
                    <?php endif; ?>

                    <form method="post" action="login.php">

                        <div class="mb-3">
                            <label class="form-label">Email address</label>
                            <input type="email" name="email" class="form-control" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Password</label>
                            <input type="password" name="password" class="form-control" required>
                        </div>

                        <button type="submit" class="btn btn-primary w-100">
                            Login
                        </button>

                    </form>

                    <p class="mt-4 text-center">
                        New to JobConnect? <a href="register.php">Create account</a>
                    </p>

                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>