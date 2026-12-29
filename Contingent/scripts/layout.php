<?php
/* Made with Open Code (AI) for the world */
declare(strict_types=1);

require_once __DIR__ . '/config.php';
require_once __DIR__ . '/autotranslate/i18n.php';

function ock_head(string $title, string $base = ''): void
{
    ?><!DOCTYPE html>
<html lang="<?php echo i18n_html_lang(); ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="color-scheme" content="dark light">
    <title><?php echo ock_h($title); ?></title>
    <script>
        (function () {
            var saved = localStorage.getItem('ock-theme');
            var browserLight = window.matchMedia && window.matchMedia('(prefers-color-scheme: light)').matches;
            document.documentElement.dataset.theme = saved || (browserLight ? 'light' : 'dark');
        })();
    </script>
    <link rel="icon" href="<?php echo $base; ?>assets/favicon.svg" type="image/svg+xml">
    <link rel="stylesheet" href="<?php echo $base; ?>assets/style.css">
    <script src="<?php echo $base; ?>assets/app.js" defer></script>
    <script>
        window.OCK_I18N = {
            themeLabel: <?php echo json_encode(t('nav.theme.label')); ?>,
            themeDark: <?php echo json_encode(t('nav.theme.dark')); ?>,
            themeLight: <?php echo json_encode(t('nav.theme.light')); ?>
        };
        window.I18N = window.OCK_I18N;
    </script>
</head>
<body>
<?php
}

function ock_header(string $active = '', string $base = ''): void
{
    ?>
<header class="site-header">
    <a class="brand" href="<?php echo $base; ?>index.php"><span class="brand-mark">OC</span><span>Open Code</span><span class="muted">/ <?php echo ock_h(t('page.title')); ?></span></a>
    <nav class="site-nav">
        <a href="<?php echo $base; ?>index.php" class="<?php echo $active === 'home' ? 'active' : ''; ?>"><?php echo ock_h(t('nav.quota')); ?></a>
        <a href="<?php echo $base; ?>settings/" class="<?php echo $active === 'settings' ? 'active' : ''; ?>"><?php echo ock_h(t('nav.settings')); ?></a>
    </nav>
    <div class="header-actions">
        <button class="icon-btn theme-toggle" id="theme-toggle" type="button" title="<?php echo ock_h(t('nav.theme.toggle')); ?>" data-help="<?php echo ock_h(t('nav.theme.help')); ?>"><span class="theme-label">Theme</span></button>
        <?php if (!empty($_SESSION['ock_user'])): ?>
            <?php if (empty(ock_load_settings()['login_bypass'])): ?>
            <a class="icon-btn" href="<?php echo $base; ?>logout.php"><?php echo ock_h(t('nav.logout')); ?></a>
            <?php endif; ?>
        <?php endif; ?>
    </div>
</header>
<?php
}

function ock_footer(string $base = ''): void
{
    ?>
<footer class="site-footer">
    <div class="wrap">
        <span>Made with Open Code (AI) for the world</span>
        <span>Open Code Contingent <?php echo OCK_APP_VERSION; ?></span>
    </div>
</footer>
<div class="help-bubble" id="help-bubble"></div>
<div class="toast" id="toast"></div>
</body>
</html>
<?php
}
