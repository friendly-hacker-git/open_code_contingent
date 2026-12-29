<?php
/* Made with Open Code (AI) for the world */
declare(strict_types=1);

require_once __DIR__ . '/../scripts/auth.php';
require_once __DIR__ . '/../scripts/config.php';
require_once __DIR__ . '/../scripts/layout.php';

/* Translation settings (family standard): current engine + status bar. */
$trCfg    = i18n_translation_config();
$trEngine = $trCfg['engine'];
$trUrl    = $trCfg['url'];
$trStatus = i18n_service_status();

ock_require_login();
$settings = ock_load_settings();
$credentials = ock_load_credentials();
$_SESSION['ock_csrf'] = bin2hex(random_bytes(16));

function ock_mask_row(string $label, string $value, string $id, string $help): void
{
    ?>
    <div class="field" data-help="<?php echo ock_h($help); ?>">
        <div class="masked-row">
            <span class="label"><?php echo ock_h($label); ?></span>
            <?php if ($value === ''): ?>
                <span class="empty"><?php echo ock_h(t('sett.empty')); ?></span>
            <?php else: ?>
                <span class="stars">****************</span>
            <?php endif; ?>
        </div>
        <button class="button link" type="button" data-reveal="<?php echo ock_h($id); ?>"><?php echo ock_h(t('sett.change')); ?></button>
        <div class="field secret-edit" id="<?php echo ock_h($id); ?>" hidden>
            <input type="text" name="<?php echo ock_h($id); ?>" placeholder="<?php echo ock_h(t('sett.newvalue')); ?>" autocomplete="off">
        </div>
    </div>
    <?php
}

ock_head(t('page.settings.title'), '../');
ock_header('settings', '../');
?>
<main class="wrap">
    <section class="hero">
        <p class="eyebrow"><?php echo ock_h(t('sett.eyebrow')); ?></p>
        <h1><?php echo ock_h(t('sett.title')); ?></h1>
        <p><?php echo ock_h(t('sett.intro')); ?></p>
    </section>

    <?php if (isset($_GET['saved'])): ?>
        <div class="hint"><?php echo ock_h(t('sett.saved')); ?></div>
    <?php endif; ?>

    <form id="settings-form" method="post" action="save.php">
        <input type="hidden" name="csrf" value="<?php echo ock_h($_SESSION['ock_csrf']); ?>">
        <div class="tabs">
            <button class="tab active" type="button" data-panel="zugang"><?php echo ock_h(t('sett.tab.access')); ?></button>
            <button class="tab" type="button" data-panel="server"><?php echo ock_h(t('sett.tab.server')); ?></button>
            <button class="tab" type="button" data-panel="sicherheit"><?php echo ock_h(t('sett.tab.security')); ?></button>
            <button class="tab" type="button" data-panel="translation"><?php echo ock_h(t('sett.tab.translation')); ?></button>
            <button class="tab" type="button" data-panel="hilfe"><?php echo ock_h(t('sett.tab.help')); ?></button>
        </div>

        <section class="panel active" id="panel-zugang">
            <div class="grid two">
                <div class="card">
                    <div class="card-head"><span class="card-title"><?php echo ock_h(t('sett.card.opensource')); ?></span></div>
                    <?php
                    ock_mask_row(t('sett.cred.username'), (string) ($credentials['username'] ?? ''), 'username', t('sett.cred.username.help'));
                    ock_mask_row(t('sett.cred.password'), (string) ($credentials['password'] ?? ''), 'password', t('sett.cred.password.help'));
                    ock_mask_row(t('sett.cred.apikey'), (string) ($credentials['api_key'] ?? ''), 'api_key', t('sett.cred.apikey.help'));
                    ock_mask_row(t('sett.cred.cookie'), (string) ($credentials['cookie'] ?? ''), 'cookie', t('sett.cred.cookie.help'));
                    ?>
                </div>
                <div class="card">
                    <div class="card-head"><span class="card-title"><?php echo ock_h(t('sett.card.webui')); ?></span></div>
                    <div class="field">
                        <label for="web_user"><?php echo ock_h(t('sett.web.user')); ?></label>
                        <input id="web_user" name="web_user" type="text" value="<?php echo ock_h((string) $settings['user']); ?>" autocomplete="username">
                        <div class="sub"><?php echo ock_h(t('sett.web.user.sub')); ?></div>
                    </div>
                    <div class="field">
                        <label for="web_pass"><?php echo ock_h(t('sett.web.pass')); ?></label>
                        <input id="web_pass" name="web_pass" type="password" placeholder="<?php echo ock_h(t('sett.web.pass.placeholder')); ?>" autocomplete="new-password">
                        <div class="sub"><?php echo ock_h(t('sett.web.pass.sub')); ?></div>
                    </div>
                    <button class="button" type="button" data-modal-open><?php echo ock_h(t('sett.web.clear')); ?></button>
                </div>
            </div>
        </section>

        <section class="panel" id="panel-server">
            <div class="card">
                <div class="card-head"><span class="card-title"><?php echo ock_h(t('sett.server.card')); ?></span><span class="card-note"><?php echo ock_h(t('sett.server.port')); ?></span></div>
                <div class="field">
                    <label for="port"><?php echo ock_h(t('sett.server.port')); ?></label>
                    <input id="port" name="port" type="number" min="1024" max="65535" value="<?php echo (int) $settings['port']; ?>">
                    <div class="sub"><?php echo ock_h(t('sett.server.port.sub', array('%port%' => (string) OCK_DEFAULT_PORT))); ?></div>
                </div>
            </div>
        </section>

        <section class="panel" id="panel-sicherheit">
            <div class="card">
                <div class="card-head"><span class="card-title"><?php echo ock_h(t('sett.security.card')); ?></span></div>
                <label class="radio-row" data-help="<?php echo ock_h(t('sett.security.local.help')); ?>">
                    <input type="radio" name="security" value="local" <?php echo ($settings['security'] ?? 'local') === 'local' ? 'checked' : ''; ?>>
                    <span><strong><?php echo ock_h(t('sett.security.local')); ?></strong><small><?php echo ock_h(t('sett.security.local.sub')); ?></small></span>
                </label>
                <label class="radio-row" data-help="<?php echo ock_h(t('sett.security.public.help')); ?>">
                    <input type="radio" name="security" value="public" <?php echo ($settings['security'] ?? 'local') === 'public' ? 'checked' : ''; ?>>
                    <span><strong><?php echo ock_h(t('sett.security.public')); ?></strong><small><?php echo ock_h(t('sett.security.public.sub')); ?></small></span>
                </label>

                <div class="sett-subtitle-row">
                    <label class="sett-subtitle"><?php echo ock_h(t('login.mode.title')); ?></label>
                </div>
                <label class="radio-row" data-help="<?php echo ock_h(t('login.mode.shown.help')); ?>">
                    <input type="radio" name="login_mode" value="login" <?php echo empty($settings['login_bypass']) ? 'checked' : ''; ?>>
                    <span><strong><?php echo ock_h(t('login.mode.shown')); ?></strong><small><?php echo ock_h(t('login.mode.shown.desc')); ?></small></span>
                </label>
                <label class="radio-row" data-help="<?php echo ock_h(t('login.mode.bypass.help')); ?>">
                    <input type="radio" name="login_mode" value="bypass" <?php echo !empty($settings['login_bypass']) ? 'checked' : ''; ?>>
                    <span><strong><?php echo ock_h(t('login.mode.bypass')); ?></strong><small><?php echo ock_h(t('login.mode.bypass.desc')); ?></small></span>
                </label>
                <p class="card-note"><?php echo ock_h(t('login.mode.note')); ?></p>

                <details class="help">
                    <summary><?php echo ock_h(t('sett.webapp.summary')); ?></summary>
                    <details>
                        <summary><?php echo ock_h(t('sett.webapp.local.summary')); ?></summary>
                        <ol>
                            <li><?php echo ock_h(t('sett.webapp.local.step1', array('%port%' => (string) $settings['port']))); ?></li>
                            <li><?php echo ock_h(t('sett.webapp.local.step2')); ?></li>
                            <li><?php echo ock_h(t('sett.webapp.local.step3')); ?></li>
                        </ol>
                    </details>
                    <details>
                        <summary><?php echo ock_h(t('sett.webapp.remote.summary')); ?></summary>
                        <ol>
                            <li><?php echo ock_h(t('sett.webapp.remote.step1', array('%port%' => (string) $settings['port']))); ?></li>
                            <li><?php echo ock_h(t('sett.webapp.remote.step2', array('%port%' => (string) $settings['port']))); ?></li>
                        </ol>
                    </details>
                </details>
            </div>
        </section>

        <!-- ==========================================================
             TAB: TRANSLATION (family standard)
             ========================================================== -->
        <section class="panel" id="panel-translation">
            <div class="card">
                <div class="card-head"><span class="card-title"><?php echo ock_h(t('sett.tab.translation')); ?></span></div>

                <div class="hint <?php echo $trStatus['error'] ? 'error' : ''; ?>" id="tr-status-bar">
                    <?php
                    if ($trStatus['mode'] === 'none') {
                        echo ock_h(t('tr.status.none'));
                    } elseif ($trStatus['error']) {
                        echo ock_h(t('tr.status.error'));
                    } elseif ($trStatus['mode'] === 'auto' && $trStatus['service']) {
                        echo ock_h(t('tr.status.auto', array('%service%' => $trStatus['service'])));
                    } elseif ($trStatus['service']) {
                        echo ock_h(t('tr.status.reachable', array('%service%' => $trStatus['service'])));
                    }
                    ?>
                </div>

                <div class="field" id="tr-url-wrap" <?php echo ($trEngine === 'libretranslate' || $trEngine === 'auto') ? '' : 'hidden'; ?>>
                    <label for="libretranslate-url"><?php echo ock_h(t('tr.url.label')); ?></label>
                    <?php $fieldUrl = $trUrl !== '' ? $trUrl : i18n_default_lt_url(); ?>
                    <input type="text" id="libretranslate-url" name="libretranslate_url"
                           value="<?php echo ock_h($fieldUrl); ?>"
                           placeholder="<?php echo ock_h(i18n_default_lt_url()); ?>" autocomplete="off">
                </div>

                <div class="field">
                    <label><?php echo ock_h(t('tr.choose')); ?></label>
                </div>

                <?php foreach (array(
                    'auto' => 'tr.auto',
                    'libretranslate' => 'tr.libretranslate',
                    'mymemory' => 'tr.mymemory',
                    'google' => 'tr.google',
                    'none' => 'tr.none',
                ) as $engine_key => $label_key): ?>
                    <label class="radio-row">
                        <span>
                            <input type="radio" name="translation_engine" value="<?php echo $engine_key; ?>" <?php echo $trEngine === $engine_key ? 'checked' : ''; ?>>
                            <?php echo ock_h(t($label_key . '.label')); ?>
                        </span>
                        <span><small><?php echo ock_h(t($label_key . '.desc')); ?></small></span>
                    </label>
                <?php endforeach; ?>
            </div>
        </section>

        <section class="panel" id="panel-hilfe">
            <div class="card">
                <div class="card-head"><span class="card-title"><?php echo ock_h(t('help.sources')); ?></span></div>
                <ul>
                    <li><?php echo ock_h(t('help.sources.1')); ?></li>
                    <li><?php echo ock_h(t('help.sources.2')); ?></li>
                    <li><?php echo ock_h(t('help.sources.3')); ?></li>
                    <li><?php echo ock_h(t('help.sources.4')); ?></li>
                </ul>
                <details class="help">
                    <summary><?php echo ock_h(t('help.cookie.title')); ?></summary>
                    <details>
                        <summary><?php echo ock_h(t('help.cookie.where')); ?></summary>
                        <ol>
                            <li><?php echo ock_h(t('help.cookie.where.1')); ?></li>
                            <li><?php echo ock_h(t('help.cookie.where.2')); ?></li>
                            <li><?php echo ock_h(t('help.cookie.where.3')); ?></li>
                            <li><?php echo ock_h(t('help.cookie.where.4')); ?></li>
                        </ol>
                    </details>
                    <details>
                        <summary><?php echo ock_h(t('help.cookie.network')); ?></summary>
                        <ol>
                            <li><?php echo ock_h(t('help.cookie.network.1')); ?></li>
                            <li><?php echo ock_h(t('help.cookie.network.2')); ?></li>
                            <li><?php echo ock_h(t('help.cookie.network.3')); ?></li>
                        </ol>
                    </details>
                    <details>
                        <summary><?php echo ock_h(t('help.cookie.addon')); ?></summary>
                        <ol>
                            <li><?php echo ock_h(t('help.cookie.addon.1')); ?></li>
                            <li><?php echo ock_h(t('help.cookie.addon.2')); ?></li>
                            <li><?php echo ock_h(t('help.cookie.addon.3')); ?></li>
                            <li><?php echo ock_h(t('help.cookie.addon.4')); ?></li>
                        </ol>
                    </details>
                    <details>
                        <summary><?php echo ock_h(t('help.cookie.why')); ?></summary>
                        <p><?php echo ock_h(t('help.cookie.why.1')); ?></p>
                        <p><?php echo ock_h(t('help.cookie.why.2')); ?></p>
                    </details>
                    <p class="card-note"><?php echo ock_h(t('help.cookie.note')); ?></p>
                </details>
                <p class="card-note"><?php echo ock_h(t('help.privacy')); ?></p>
            </div>
        </section>

        <div class="save-bar">
            <span class="note"><?php echo ock_h(t('sett.save.note')); ?></span>
            <button class="button primary" type="submit" form="settings-form"><?php echo ock_h(t('sett.save')); ?></button>
        </div>
    </form>
</main>

<div class="modal-backdrop" id="modal-backdrop">
    <form class="modal" method="post" action="save.php">
        <input type="hidden" name="csrf" value="<?php echo ock_h($_SESSION['ock_csrf']); ?>">
        <input type="hidden" name="action" value="clear">
        <h2><?php echo ock_h(t('sett.modal.title')); ?></h2>
        <p><?php echo ock_h(t('sett.modal.text')); ?></p>
        <div class="modal-actions">
            <button class="button" type="button" data-modal-close><?php echo ock_h(t('sett.modal.cancel')); ?></button>
            <button class="button primary" type="submit"><?php echo ock_h(t('sett.modal.delete')); ?></button>
        </div>
    </form>
</div>
<?php ock_footer('../'); ?>
