<?php
/* Made with Open Code (AI) for the world */
declare(strict_types=1);

require_once __DIR__ . '/scripts/auth.php';
require_once __DIR__ . '/scripts/quota.php';
require_once __DIR__ . '/scripts/layout.php';

ock_require_login();
$quota = ock_fetch_quota();
$colors = ['purple', 'blue', 'cyan'];

ock_head(t('page.title'));
ock_header('home');
?>
<main class="wrap">
    <section class="hero">
        <p class="eyebrow"><?php echo ock_h(t('dash.eyebrow')); ?></p>
        <h1><?php echo ock_h(t('dash.title')); ?></h1>
        <p><?php echo ock_h(t('dash.intro')); ?></p>
        <div class="status-line">
            <span class="status-dot <?php echo $quota['api_ok'] ? '' : 'off'; ?>"></span>
            <span><?php echo ock_h($quota['api_ok'] ? t('dash.api.ok') : t('dash.api.off')); ?></span>
            <span>/</span>
            <span><?php echo ock_h(t('dash.updated')); ?> <?php echo ock_h($quota['updated']); ?></span>
        </div>
    </section>

    <?php if (!empty($quota['warnings'])): ?>
        <div class="hint error">
            <?php foreach ($quota['warnings'] as $warning): ?>
                <div><?php echo ock_h($warning); ?></div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

    <section class="grid">
        <article class="card wide">
            <div class="card-head">
                <span class="card-title"><?php echo ock_h(t('dash.go.title')); ?></span>
                <span class="card-note"><?php echo ock_h($quota['go_note']); ?></span>
            </div>
            <?php if (empty($quota['go'])): ?>
                <div class="hint"><?php echo ock_h(t('dash.go.empty')); ?></div>
            <?php else: ?>
                <?php foreach ($quota['go'] as $index => $window): ?>
                    <div class="bar-row">
                        <div class="bar-head">
                            <span><?php echo ock_h($window['label']); ?></span>
                            <span><?php echo (int) $window['percent']; ?> %</span>
                        </div>
                        <div class="bar-track">
                            <div class="bar-fill <?php echo $colors[$index % count($colors)]; ?>"
                                 style="width: <?php echo min(100, max(0, (int) $window['percent'])); ?>%"></div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </article>

        <article class="card">
            <div class="card-head">
                <span class="card-title"><?php echo ock_h(t('dash.month.title')); ?></span>
                <span class="card-note"><?php echo ock_h(t('dash.month.note')); ?></span>
            </div>
            <div class="metric">$<?php echo number_format($quota['month']['cost'], 2, ',', '.'); ?></div>
            <div class="metric-label"><?php echo ock_h(t('dash.month.cost')); ?></div>
            <dl class="kv spaced">
                <div><dt><?php echo ock_h(t('dash.month.requests')); ?></dt><dd><?php echo number_format($quota['month']['requests'], 0, ',', '.'); ?></dd></div>
                <div><dt><?php echo ock_h(t('dash.month.tokens')); ?></dt><dd><?php echo number_format($quota['month']['tokens'], 0, ',', '.'); ?></dd></div>
            </dl>
        </article>

        <article class="card">
            <div class="card-head">
                <span class="card-title"><?php echo ock_h(t('dash.total.title')); ?></span>
                <span class="card-note"><?php echo ock_h(t('dash.total.note')); ?></span>
            </div>
            <div class="metric">$<?php echo number_format($quota['total']['cost'], 2, ',', '.'); ?></div>
            <div class="metric-label"><?php echo ock_h(t('dash.total.cost')); ?></div>
            <dl class="kv spaced">
                <div><dt><?php echo ock_h(t('dash.total.requests')); ?></dt><dd><?php echo number_format($quota['total']['requests'], 0, ',', '.'); ?></dd></div>
                <div><dt><?php echo ock_h(t('dash.total.models')); ?></dt><dd><?php echo (int) $quota['model_count']; ?></dd></div>
            </dl>
        </article>

        <article class="card">
            <div class="card-head">
                <span class="card-title"><?php echo ock_h(t('dash.balance.title')); ?></span>
                <span class="card-note"><?php echo ock_h(t('dash.balance.note')); ?></span>
            </div>
            <?php if ($quota['balance'] !== null): ?>
                <div class="metric">$<?php echo number_format($quota['balance'], 2, ',', '.'); ?></div>
            <?php else: ?>
                <div class="metric">—</div>
            <?php endif; ?>
            <div class="metric-label"><?php echo ock_h($quota['balance_note']); ?></div>
            <div class="hint compact"><?php echo ock_h(t('dash.balance.hint')); ?></div>
        </article>
    </section>

    <div class="actions">
        <a class="button primary" href="<?php echo OCK_LOGIN_URL; ?>" target="_blank" rel="noopener"><?php echo ock_h(t('dash.topup')); ?> ↗</a>
        <a class="button" href="settings/"><?php echo ock_h(t('dash.settings')); ?></a>
        <button class="button" type="button" onclick="window.location.reload()"><?php echo ock_h(t('dash.refresh')); ?></button>
    </div>
</main>
<?php ock_footer(); ?>
