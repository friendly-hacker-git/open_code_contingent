<?php
/* Made with Open Code (AI) for the world */
declare(strict_types=1);

require_once __DIR__ . '/scripts/auth.php';
require_once __DIR__ . '/scripts/layout.php';

ock_session();
ock_enforce_security();
if (!empty($_SESSION['ock_user'])) {
    header('Location: index.php');
    exit;
}
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $user = isset($_POST['user']) && is_string($_POST['user']) ? trim($_POST['user']) : '';
    $pass = isset($_POST['pass']) && is_string($_POST['pass']) ? $_POST['pass'] : '';
    if (ock_try_login($user, $pass)) {
        header('Location: index.php');
        exit;
    }
    $error = t('login.error');
}
ock_head(t('page.login.title'));
?>
<main class="login-wrap">
    <form class="login-card" method="post" action="login.php">
        <p class="eyebrow"><?php echo ock_h(t('login.eyebrow')); ?></p>
        <h1><?php echo ock_h(t('login.title')); ?></h1>
        <p><?php echo ock_h(t('login.intro')); ?></p>
        <?php if ($error !== ''): ?>
            <div class="hint error"><?php echo ock_h($error); ?></div>
        <?php endif; ?>
        <div class="field">
            <label for="user"><?php echo ock_h(t('login.user')); ?></label>
            <input id="user" name="user" type="text" autocomplete="username" required autofocus>
        </div>
        <div class="field">
            <label for="pass"><?php echo ock_h(t('login.pass')); ?></label>
            <input id="pass" name="pass" type="password" autocomplete="current-password" required>
        </div>
        <button class="button primary" type="submit"><?php echo ock_h(t('login.submit')); ?></button>
    </form>
</main>
<?php ock_footer(); ?>
