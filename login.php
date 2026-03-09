<?php
// setting the custom metadata
$pageTitle = "Reclaim | Login";
$pageDesc = "Reclaim Admin Login";

require_once './inc/config.php';
require_once './inc/Database.php';
require_once './inc/CRUD.php';
require_once './inc/Sessions.php';

// adding the header
require './templates/header.php';

// redirect a user if they are already logged in
if (Session::isLoggedIn()) {
    header('Location: admin_console.php');
    exit;
}

$crud = null;

// get user info
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $db = new Database();
    $pdo = $db->getConnection();
    $crud = new CRUD($pdo);

    // get login form details
    $email = trim($_POST["email"] ?? '');
    $password = $_POST["password"] ?? '';

    // attempt to login
    $logged_in_user = $crud->login($email, $password);

    if ($logged_in_user) {
        // login successful, set session variables
        Session::set('name', $logged_in_user['name']);
        Session::set('admin_id', $logged_in_user['id']);

        // redirect to dashboard
        header('Location: admin_console.php');
        exit;
    }
}

?>
    <section class="login-register">
        <div class="login-hero">
        </div>
        <div class="login-register-div contact-container">
            <div class="login-container contact-card">
                <?php if (!empty($_GET['registered']) && (!$crud || empty($crud->errors['login_error']))): ?>
                    <div class="alert alert-success">Account created! Please log in.</div>
                <?php endif; ?>
                <?php if ($crud && !empty($crud->errors['login_error'])): ?>
                    <p class="alert alert-danger"><?= $crud->errors['login_error']; ?></p>
                <?php endif; ?>
                <h3>Administrator Login</h3>
                <p>Sign in to manage lost and found items</p>
                <form class="login-form" method="post">
                    <label for="email">Email *</label>
                    <input id="email" name="email" type="email" required placeholder="your@email.com" value="<?= htmlspecialchars($email ?? '') ?>">
                    <label for="password">Password *</label>
                    <input id="password" name="password" type="password" required placeholder="••••••••">
                    <button type="submit" class="btn btn--primary">Sign In</button>
                </form>
            </div>
        </div>
    </section>
<?php
// adding the footer
require './templates/footer.php'; ?>