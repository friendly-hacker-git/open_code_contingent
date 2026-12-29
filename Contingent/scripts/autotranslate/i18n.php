<?php
/* ============================================================================
   Made with Open Code (AI) for the world
   I18N / LANGUAGE SYSTEM  (public HTML template)
   ============================================================================
   Every visible text lives in this ONE file ("translation strings").

   How it works:
     1. The browser's language is read from "Accept-Language".
     2. English (en) and German (de) are maintained by hand in the two
        tables $I18N_EN and $I18N_DE below.
     3. Every other language is translated automatically – through a
        translation engine that you choose in the settings page
        ("Translation engine" tab):
           - "Automatic"          : LibreTranslate if reachable, otherwise
                                    MyMemory, then Google Cloud Translate.
           - "Only MyMemory"      : always MyMemory (free web service).
           - "Only LibreTranslate": always your own LibreTranslate server
                                    (the URL is stored in the per-user data folder).
           - "Only Google Cloud Translate": always the Google web service.
           - "No Translation"     : the interface always stays English – fastest
                                    and most friendly to the server.
        The result is cached in the per-user folder "i18n-cache/<lang>.php",
        so every language is translated only once (first time requested).
     4. If the automatic translation fails, everything falls back to English
        (= the "No Translation" behaviour).

   This template only has a settings page, so the string table below contains
   exactly the texts that this page uses. Add new keys here when you add more
   pages (English first, then German).

Use in the pages:   require .../scripts/autotranslate/i18n.php;
                        echo t('page.settings.title');
   ============================================================================ */

require_once __DIR__ . '/../config.php';

/* ------------------------------------------------------------------ */
/*  English strings (the base – also used as the fallback language).   */
/* ------------------------------------------------------------------ */

$I18N_EN = array(
    /* ---- brand / page basics ---- */
    'page.title'          => 'Open Code Contingent',
    'page.login.title'    => 'Sign in - Open Code',
    'page.settings.title' => 'Settings - Open Code',
    'brand.tagline'       => 'Live view of your Open Code usage',

    /* ---- login ---- */
    'login.eyebrow'    => 'Open Code / Sign in',
    'login.title'      => 'Sign in',
    'login.intro'      => 'This interface is password protected. The default is admin / admin.',
    'login.user'       => 'Username',
    'login.pass'       => 'Password',
    'login.submit'     => 'Sign in',
    'login.error'      => 'Wrong username or password.',

    /* ---- dashboard ---- */
    'dash.eyebrow'     => 'Open Code / Account',
    'dash.title'       => 'Your quota',
    'dash.intro'       => 'Live view of your Open Code usage. The values come straight from your workspace\'s console endpoints and are not stored permanently.',
    'dash.api.ok'      => 'API connected',
    'dash.api.off'     => 'API not connected',
    'dash.updated'     => 'Updated',
    'dash.go.title'    => 'Go quota',
    'dash.go.note'     => 'rolling windows',
    'dash.go.empty'    => 'Without a Go subscription Open Code provides no percentage values. The usage is still shown below from the usage history.',
    'dash.month.title' => 'This month',
    'dash.month.note'  => 'UTC',
    'dash.month.cost'  => 'Spent since the 1st of the month',
    'dash.month.requests' => 'Requests',
    'dash.month.tokens' => 'Tokens',
    'dash.total.title' => 'Total',
    'dash.total.note'  => 'since account start',
    'dash.total.cost'  => 'Spent so far',
    'dash.total.requests' => 'Requests',
    'dash.total.models' => 'Models',
    'dash.balance.title' => 'Balance',
    'dash.balance.note' => 'optional',
    'dash.balance.hint' => 'A console session cookie can be stored in the settings for the balance. It is encrypted exactly like the API key.',
    'dash.topup'       => 'Top up quota',

    /* ---- quota.php messages ---- */
    'quota.go.none'     => 'No Go data available.',
    'quota.balance.note' => 'The balance is only visible with a console session.',
    'quota.warn.apikey' => 'Please save an API key in the settings first.',
    'quota.go.rolling' => '5 hours',
    'quota.go.weekly'  => 'week',
    'quota.go.monthly' => 'month',
    'quota.go.active' => 'The Go quota is active.',
    'quota.go.inactive' => 'No Go subscription active - the percentage bars stay empty.',
    'quota.go.unavailable' => 'The Go quota is currently not reachable (%status%).',
    'quota.warn.usage' => 'The usage values are not reachable (%status%).',
    'dash.settings'    => 'Settings',
    'dash.refresh'     => 'Refresh',

    /* ---- header / nav ---- */
    'nav.quota'        => 'Quota',
    'nav.settings'     => 'Settings',
    'nav.logout'       => 'Sign out',
    'nav.theme.toggle' => 'Switch theme',
    'nav.theme.label'  => 'Theme',
    'nav.theme.dark'   => 'Dark',
    'nav.theme.light'  => 'Light',
    'nav.theme.help'   => 'Switch the theme between dark and light; without your own choice the view follows the browser theme',

    /* ---- settings: common ---- */
    'sett.eyebrow'     => 'Open Code / Settings',
    'sett.title'       => 'Settings',
    'sett.intro'       => 'Credentials are stored encrypted. After saving only stars remain - the values never leave the server again.',
    'sett.saved'       => 'Settings have been saved.',
    'sett.tab.access'  => 'Credentials',
    'sett.tab.server'  => 'Server',
    'sett.tab.security' => 'Security',
    'sett.tab.translation' => 'Translation',
    'sett.tab.help'    => 'Help',
    'sett.empty'       => 'not stored',
    'sett.change'      => 'Change',
    'sett.newvalue'    => 'Enter a new value',

    /* ---- settings: credentials tab ---- */
    'sett.card.opensource' => 'Open Code',
    'sett.cred.username' => 'Username',
    'sett.cred.username.help' => 'Login name for the Open Code console.',
    'sett.cred.password' => 'Password',
    'sett.cred.password.help' => 'Password for the Open Code console.',
    'sett.cred.apikey' => 'API key',
    'sett.cred.apikey.help' => 'Key for the Open Code API (oc_sk_...).',
    'sett.cred.cookie' => 'Session cookie',
    'sett.cred.cookie.help' => 'Optional: auth cookie from .opencode.ai for the balance. Instructions in the "Help" tab.',
    'sett.card.webui'  => 'Web interface',
    'sett.web.user'    => 'Username',
    'sett.web.user.sub' => 'Default: admin',
    'sett.web.pass'    => 'New web password',
    'sett.web.pass.sub' => 'Default: admin - changeable after the first sign in.',
    'sett.web.pass.placeholder' => 'Leave empty = unchanged',
    'sett.web.clear'   => 'Delete credentials',
    'sett.modal.title' => 'Delete the credentials?',
    'sett.modal.text'  => 'The encrypted store is removed. Afterwards the API key and login data have to be entered again.',
    'sett.modal.cancel' => 'Cancel',
    'sett.modal.delete' => 'Delete',
    'sett.save.note'   => 'Empty fields stay unchanged.',
    'sett.save'        => 'Save',

    /* ---- settings: server tab ---- */
    'sett.server.card' => 'Web server',
    'sett.server.port' => 'Port',
    'sett.server.port.sub' => 'Default port of this project: %port%. Restart the server after a change.',

    /* ---- settings: security tab ---- */
    'sett.security.card' => 'Access to the web UI',
    'sett.security.local' => 'Local only',
    'sett.security.local.sub' => 'Default. The web UI is reachable on this machine only.',
    'sett.security.local.help' => 'Only localhost and 127.0.0.1 may access it.',
    'sett.security.public' => 'Public',
    'sett.security.public.sub' => 'Access from the network. The password prompt stays active; restart the server after a change.',
    'sett.security.public.help' => 'All network clients can reach the login page.',
    'login.mode.title' => 'Login',
    'login.mode.shown' => 'Show login',
    'login.mode.shown.desc' => 'Default. Every visit asks for the login first.',
    'login.mode.shown.help' => 'The password prompt stays active.',
    'login.mode.bypass' => 'Bypass login',
    'login.mode.bypass.desc' => 'No login: page AND settings open directly.',
    'login.mode.bypass.help' => 'Nobody is asked for the password any more.',
    'login.mode.note' => 'Only for a trusted home network - ideally together with "Local only".',
    'sett.webapp.summary' => 'Use as a web app in the app launcher',
    'sett.webapp.local.summary' => 'On the local machine',
    'sett.webapp.local.step1' => 'Open the page via localhost:%port% in the browser.',
    'sett.webapp.local.step2' => 'Choose "Webapps" in the application launcher.',
    'sett.webapp.local.step3' => 'Add the page as a web app.',
    'sett.webapp.remote.summary' => 'On a remote client',
    'sett.webapp.remote.step1' => 'Enter the following in your terminal on the remote client: ssh -L %port%:localhost:%port% user@your-servers-ip',
    'sett.webapp.remote.step2' => 'Open the address in the browser: localhost:%port%',

    /* ---- settings: help tab ---- */
    'help.sources'     => 'Data sources',
    'help.sources.1'   => 'API status and model list: /zen/v1/models',
    'help.sources.2'   => 'Go percentages: /zen/go/v1/usage - Go subscription only',
    'help.sources.3'   => 'Usage and costs: /console/api/usage/summary and /console/api/usage/cost-by-day',
    'help.sources.4'   => 'Balance: /console/api/billing/status - needs the console session cookie',
    'help.cookie.title' => 'Console session cookie for the balance',
    'help.cookie.where' => 'Where do I find the cookie?',
    'help.cookie.where.1' => 'Sign in at https://opencode.ai/console/login.',
    'help.cookie.where.2' => 'Press F12, then Application or Storage, then Cookies, then opencode.ai.',
    'help.cookie.where.3' => 'Look for the cookie "auth" and copy its value.',
    'help.cookie.where.4' => 'Paste the value in the "Credentials" tab at "Session cookie" and save.',
    'help.cookie.network' => 'Alternative: through the network tab',
    'help.cookie.network.1' => 'With the console open press F12 and reload the page.',
    'help.cookie.network.2' => 'Pick a request and look for the request header Cookie: auth=...',
    'help.cookie.network.3' => 'Copy only the part after auth= - not auth= itself.',
    'help.cookie.addon' => 'Read it out with a browser add-on',
    'help.cookie.addon.1' => 'Install a trustworthy add-on that can show cookies (e.g. a cookie editor).',
    'help.cookie.addon.2' => 'Be signed in to the console and show the cookies for opencode.ai.',
    'help.cookie.addon.3' => 'Look for the cookie "auth" and copy its value.',
    'help.cookie.addon.4' => 'Paste the value in the "Credentials" tab at "Session cookie" and save.',
    'help.cookie.why'  => 'Why is it needed?',
    'help.cookie.why.1' => 'Only for the balance display via /console/api/billing/status. Without the cookie the quota and costs stay visible with the API key; the balance card then shows "The balance is only visible with a console session".',
    'help.cookie.why.2' => 'The value is stored encrypted in ~/.config/open-code-contingent/credentials.bin. When the session expires simply enter a fresh cookie.',
    'help.cookie.note' => 'Cookies are only created when the browser allows them and no add-ons block storing or reading them. If the cookie is missing, check the browser settings and the installed add-ons first.',
    'help.privacy'     => 'No usage data is stored permanently. Only the entered credentials are stored encrypted in the user profile.',

    /* ---- translation tab (engine strings, family standard) ---- */
    'tr.status.none'   => 'no auto translation active',
    'tr.status.error'  => 'Error! No service available!',
    'tr.status.auto'   => 'Currently used: %service%',
    'tr.status.reachable' => '%service% is reachable.',
    'tr.choose'        => 'Choose a translation service:',
    'tr.auto.label'    => 'Automatic (recommended)',
    'tr.auto.desc'     => 'Use LibreTranslate if it is available, otherwise MyMemory, then Google Cloud Translate.',
    'tr.mymemory.label' => 'Only MyMemory',
    'tr.mymemory.desc' => 'Always use the free MyMemory web service.',
    'tr.libretranslate.label' => 'Only LibreTranslate',
    'tr.libretranslate.desc' => 'Always use your own LibreTranslate server.',
    'tr.google.label'  => 'Only Google Cloud Translate',
    'tr.google.desc'   => 'Always use the Google Cloud Translate web service.',
    'tr.none.label'    => 'No Translation',
    'tr.none.desc'     => 'Only english. Resource friendly and very fast.',
    'tr.url.label'     => 'LibreTranslate address (URL)',
    'btn.save.translation' => 'Save translation settings',
    'msg.translation_saved' => 'Translation settings saved.',
        'tr.service.libre'          => 'LibreTranslate',
    'tr.service.mymemory'       => 'MyMemory',
    'tr.service.google'         => 'Google Cloud Translate',
);

/* ------------------------------------------------------------------ */
/*  German strings (maintained by hand).                               */
/* ------------------------------------------------------------------ */

$I18N_DE = array(
    /* ---- Branding / Seitentitel ---- */
    'page.title'          => 'Open Code Contingent',
    'page.login.title'    => 'Anmelden – Open Code',
    'page.settings.title' => 'Einstellungen – Open Code',
    'brand.tagline'       => 'Live-Ansicht deiner Open-Code-Nutzung',

    /* ---- Anmeldung ---- */
    'login.eyebrow'    => 'Open Code / Zugang',
    'login.title'      => 'Anmelden',
    'login.intro'      => 'Diese Oberfläche ist passwortgeschützt. Standard ist admin / admin.',
    'login.user'       => 'Benutzername',
    'login.pass'       => 'Passwort',
    'login.submit'     => 'Anmelden',
    'login.error'      => 'Benutzername oder Passwort ist falsch.',

    /* ---- Dashboard ---- */
    'dash.eyebrow'     => 'Open Code / Konto',
    'dash.title'       => 'Dein Contingent',
    'dash.intro'       => 'Live-Ansicht deiner Open-Code-Nutzung. Die Werte kommen direkt von den Console-Endpunkten deines Workspaces und werden nicht dauerhaft gespeichert.',
    'dash.api.ok'      => 'API verbunden',
    'dash.api.off'     => 'API nicht verbunden',
    'dash.updated'     => 'Aktualisiert',
    'dash.go.title'    => 'Go-Contingent',
    'dash.go.note'     => 'rollierende Fenster',
    'dash.go.empty'    => 'Ohne Go-Abo stellt Open Code keine Prozentwerte bereit. Der Verbrauch wird unten trotzdem aus der Nutzungshistorie angezeigt.',
    'dash.month.title' => 'Diesen Monat',
    'dash.month.note'  => 'UTC',
    'dash.month.cost'  => 'Ausgegeben seit dem 1. des Monats',
    'dash.month.requests' => 'Anfragen',
    'dash.month.tokens' => 'Tokens',
    'dash.total.title' => 'Gesamt',
    'dash.total.note'  => 'seit Kontobeginn',
    'dash.total.cost'  => 'Bisher ausgegeben',
    'dash.total.requests' => 'Anfragen',
    'dash.total.models' => 'Modelle',
    'dash.balance.title' => 'Guthaben',
    'dash.balance.note' => 'optional',
    'dash.balance.hint' => 'Für das Guthaben kann in den Einstellungen ein Console-Sitzungscookie hinterlegt werden. Es wird genauso verschlüsselt wie der API-Key.',
    'dash.topup'       => 'Contingent auffüllen',

    /* ---- quota.php-Meldungen ---- */
    'quota.go.none'     => 'Keine Go-Daten vorhanden.',
    'quota.balance.note' => 'Guthaben ist nur mit Console-Sitzung sichtbar.',
    'quota.warn.apikey' => 'Bitte zuerst einen API-Key in den Einstellungen speichern.',
    'quota.go.rolling' => '5 Stunden',
    'quota.go.weekly'  => 'Woche',
    'quota.go.monthly' => 'Monat',
    'quota.go.active' => 'Go-Contingent ist aktiv.',
    'quota.go.inactive' => 'Kein Go-Abo aktiv – die Prozentbalken bleiben leer.',
    'quota.go.unavailable' => 'Go-Contingent derzeit nicht abrufbar (%status%).',
    'quota.warn.usage' => 'Verbrauchswerte nicht abrufbar (%status%).',
    'dash.settings'    => 'Einstellungen',
    'dash.refresh'     => 'Aktualisieren',

    /* ---- Kopfzeile / Navigation ---- */
    'nav.quota'        => 'Contingent',
    'nav.settings'     => 'Einstellungen',
    'nav.logout'       => 'Abmelden',
    'nav.theme.toggle' => 'Design wechseln',
    'nav.theme.label'  => 'Design',
    'nav.theme.dark'   => 'Dunkel',
    'nav.theme.light'  => 'Hell',
    'nav.theme.help'   => 'Design zwischen dunkel und hell wechseln; ohne eigene Wahl folgt die Ansicht dem Browserthema',

    /* ---- Einstellungen: Allgemeines ---- */
    'sett.eyebrow'     => 'Open Code / Einstellungen',
    'sett.title'       => 'Einstellungen',
    'sett.intro'      => 'Zugangsdaten werden verschlüsselt gespeichert. Nach dem Speichern erscheinen nur noch Sternchen – die Werte verlassen den Server nicht wieder.',
    'sett.saved'       => 'Einstellungen wurden gespeichert.',
    'sett.tab.access'  => 'Zugangsdaten',
    'sett.tab.server'  => 'Server',
    'sett.tab.security' => 'Sicherheit',
    'sett.tab.translation' => 'Übersetzung',
    'sett.tab.help'    => 'Hilfe',
    'sett.empty'       => 'nicht hinterlegt',
    'sett.change'      => 'Ändern',
    'sett.newvalue'    => 'Neuen Wert eingeben',

    /* ---- Einstellungen: Zugangsdaten ---- */
    'sett.card.opensource' => 'Open Code',
    'sett.cred.username' => 'Benutzername',
    'sett.cred.username.help' => 'Loginname für die Open Code Console.',
    'sett.cred.password' => 'Passwort',
    'sett.cred.password.help' => 'Passwort für die Open Code Console.',
    'sett.cred.apikey' => 'API-Key',
    'sett.cred.apikey.help' => 'Schlüssel für die Open-Code-API (oc_sk_...).',
    'sett.cred.cookie' => 'Sitzungscookie',
    'sett.cred.cookie.help' => 'Optional: auth-Cookie von .opencode.ai für das Guthaben. Anleitung im Tab „Hilfe“.',
    'sett.card.webui'  => 'Web-Oberfläche',
    'sett.web.user'    => 'Benutzername',
    'sett.web.user.sub' => 'Standard: admin',
    'sett.web.pass'    => 'Neues Web-Passwort',
    'sett.web.pass.sub' => 'Standard: admin – änderbar nach der ersten Anmeldung.',
    'sett.web.pass.placeholder' => 'Leer lassen = unverändert',
    'sett.web.clear'   => 'Zugangsdaten löschen',
    'sett.modal.title' => 'Zugangsdaten löschen?',
    'sett.modal.text'  => 'Der verschlüsselte Speicher wird entfernt. Danach müssen API-Key und Logindaten neu eingegeben werden.',
    'sett.modal.cancel' => 'Abbrechen',
    'sett.modal.delete' => 'Löschen',
    'sett.save.note'   => 'Leere Felder bleiben unverändert.',
    'sett.save'        => 'Speichern',

    /* ---- Einstellungen: Server ---- */
    'sett.server.card' => 'Webserver',
    'sett.server.port' => 'Port',
    'sett.server.port.sub' => 'Standardport dieses Projekts: %port%. Nach Änderung den Server neu starten.',

    /* ---- Einstellungen: Sicherheit ---- */
    'sett.security.card' => 'Zugriff auf das Web-UI',
    'sett.security.local' => 'Nur lokal',
    'sett.security.local.sub' => 'Standard. Das Web-UI ist ausschließlich auf diesem Rechner erreichbar.',
    'sett.security.local.help' => 'Nur localhost und 127.0.0.1 dürfen zugreifen.',
    'sett.security.public' => 'Öffentlich',
    'sett.security.public.sub' => 'Zugriff aus dem Netzwerk. Die Passwortabfrage bleibt aktiv; nach Änderung den Server neu starten.',
    'sett.security.public.help' => 'Alle Netzwerkclienten können die Anmeldeseite erreichen.',
    'login.mode.title' => 'Anmeldung',
    'login.mode.shown' => 'Anmeldung anzeigen',
    'login.mode.shown.desc' => 'Standard. Jeder Besuch fragt zuerst nach der Anmeldung.',
    'login.mode.shown.help' => 'Die Passwortabfrage bleibt aktiv.',
    'login.mode.bypass' => 'Anmeldung umgehen',
    'login.mode.bypass.desc' => 'Keine Anmeldung: Seite UND Einstellungen öffnen direkt.',
    'login.mode.bypass.help' => 'Niemand wird mehr nach dem Passwort gefragt.',
    'login.mode.note' => 'Nur für ein vertrautes Heimnetz – idealerweise zusammen mit „Nur lokal“.',
    'sett.webapp.summary' => 'Als Web-App im Startmenü nutzen',
    'sett.webapp.local.summary' => 'Auf dem lokalen Rechner',
    'sett.webapp.local.step1' => 'Seite via localhost:%port% im Browser öffnen.',
    'sett.webapp.local.step2' => 'Im Appstarter „Webapps“ wählen.',
    'sett.webapp.local.step3' => 'Seite als Webapp hinzufügen.',
    'sett.webapp.remote.summary' => 'Auf entferntem Client',
    'sett.webapp.remote.step1' => 'Gebe folgendes in dein Terminal im entfernten Client ein: ssh -L %port%:localhost:%port% user@your-servers-ip',
    'sett.webapp.remote.step2' => 'Adresse im Browser öffnen: localhost:%port%',

    /* ---- Einstellungen: Hilfe ---- */
    'help.sources'     => 'Datenquellen',
    'help.sources.1'   => 'API-Status und Modellliste: /zen/v1/models',
    'help.sources.2'   => 'Go-Prozente: /zen/go/v1/usage – nur mit Go-Abo',
    'help.sources.3'   => 'Verbrauch und Kosten: /console/api/usage/summary und /console/api/usage/cost-by-day',
    'help.sources.4'   => 'Guthaben: /console/api/billing/status – benötigt das Console-Sitzungscookie',
    'help.cookie.title' => 'Console-Sitzungscookie für das Guthaben',
    'help.cookie.where' => 'Wo finde ich den Cookie?',
    'help.cookie.where.1' => 'Bei https://opencode.ai/console/login anmelden.',
    'help.cookie.where.2' => 'F12 drücken → Application bzw. Storage → Cookies → opencode.ai.',
    'help.cookie.where.3' => 'Den Cookie auth suchen und seinen Wert kopieren.',
    'help.cookie.where.4' => 'Wert im Tab Zugangsdaten bei Sitzungscookie einfügen und speichern.',
    'help.cookie.network' => 'Alternativ über den Netzwerk-Tab',
    'help.cookie.network.1' => 'Mit geöffneter Console F12 drücken und die Seite neu laden.',
    'help.cookie.network.2' => 'Eine Anfrage auswählen und im Request-Header Cookie: auth=… suchen.',
    'help.cookie.network.3' => 'Nur den Teil nach auth= kopieren – nicht auth= selbst.',
    'help.cookie.addon' => 'Mit einem Browser-Addon auslesen',
    'help.cookie.addon.1' => 'Ein vertrauenswürdiges Addon installieren, das Cookies anzeigen kann (z. B. ein Cookie-Editor).',
    'help.cookie.addon.2' => 'Bei der Console angemeldet sein und die Cookies für opencode.ai anzeigen lassen.',
    'help.cookie.addon.3' => 'Den Cookie auth suchen und seinen Wert kopieren.',
    'help.cookie.addon.4' => 'Wert im Tab Zugangsdaten bei Sitzungscookie einfügen und speichern.',
    'help.cookie.why'  => 'Warum wird er gebraucht?',
    'help.cookie.why.1' => 'Nur für die Guthaben-Anzeige über /console/api/billing/status. Ohne Cookie bleiben Contingent und Kosten mit dem API-Key sichtbar; die Guthaben-Karte zeigt dann „Guthaben ist nur mit Console-Sitzung sichtbar“.',
    'help.cookie.why.2' => 'Der Wert wird verschlüsselt in ~/.config/open-code-contingent/credentials.bin gespeichert. Wenn die Sitzung abläuft, einfach einen frischen Cookie eintragen.',
    'help.cookie.note' => 'Cookies werden nur angelegt, wenn sie im Browser erlaubt sind und keine Addons das Speichern oder Auslesen unterbinden. Wenn der Cookie fehlt, zuerst die Browser-Einstellungen und installierten Addons prüfen.',
    'help.privacy'     => 'Es werden keine Verbrauchsdaten dauerhaft gespeichert. Nur die eingegebenen Zugangsdaten liegen verschlüsselt im Benutzerprofil.',

    /* ---- Translation tab (engine standard) ---- */
    'tr.status.none'   => 'keine automatische Übersetzung aktiv',
    'tr.status.error'  => 'Fehler! Kein Dienst verfügbar!',
    'tr.status.auto'   => 'Aktuell genutzt: %service%',
    'tr.status.reachable' => '%service% ist erreichbar.',
    'tr.choose'        => 'Übersetzungsdienst wählen:',
    'tr.auto.label'    => 'Automatisch (empfohlen)',
    'tr.auto.desc'     => 'LibreTranslate nutzen, falls verfügbar, sonst MyMemory, dann Google Cloud Translate.',
    'tr.mymemory.label' => 'Nur MyMemory',
    'tr.mymemory.desc' => 'Immer den kostenlosen MyMemory-Webdienst nutzen.',
    'tr.libretranslate.label' => 'Nur LibreTranslate',
    'tr.libretranslate.desc' => 'Immer den eigenen LibreTranslate-Server nutzen.',
    'tr.google.label'  => 'Nur Google Cloud Translate',
    'tr.google.desc'   => 'Immer den Google-Cloud-Translate-Webdienst nutzen.',
    'tr.none.label'    => 'Keine Übersetzung',
    'tr.none.desc'     => 'Nur englisch. Ressourcenschonend und sehr schnell.',
    'tr.url.label'     => 'LibreTranslate-Adresse (URL)',
    'btn.save.translation' => 'Übersetzungseinstellungen speichern',
    'msg.translation_saved' => 'Übersetzungseinstellungen gespeichert.',
        'tr.service.libre'          => 'LibreTranslate',
    'tr.service.mymemory'       => 'MyMemory',
    'tr.service.google'         => 'Google Cloud Translate',
);

/* ------------------------------------------------------------------ */
/*  Language detection (from the browser's "Accept-Language" header).  */
/* ------------------------------------------------------------------ */

function i18n_lang() {
    $header = isset($_SERVER['HTTP_ACCEPT_LANGUAGE']) ? $_SERVER['HTTP_ACCEPT_LANGUAGE'] : '';
    if ($header === '') { return 'en'; }

    $best   = 'en';
    $bestQ  = 0.0;

    foreach (explode(',', $header) as $part) {
        $part = trim($part);
        if ($part === '') { continue; }

        $bits = explode(';', $part);
        $tag  = strtolower(trim($bits[0]));
        $q    = 1.0;

        if (isset($bits[1])) {
            $qbit = trim($bits[1]);
            if (stripos($qbit, 'q=') === 0) {
                $q = floatval(substr($qbit, 2));
            }
        }
        if ($tag === '*') { continue; }

        /* Reduce "de-DE", "pt-BR", ... to the main language ("de", "pt"). */
        $lang = (strlen($tag) >= 2) ? substr($tag, 0, 2) : $tag;

        if ($q > $bestQ) { $bestQ = $q; $best = $lang; }
    }

    return ($best !== '') ? $best : 'en';
}

/* ------------------------------------------------------------------ */
/*  Translation engine selection (from the settings page).             */
/* ------------------------------------------------------------------ */

/* $reload = true re-reads the config file and refreshes the cache. The
   settings page calls this right after it saved a new engine, so the page
   shows the freshly saved value immediately (not a cached old one). */
function i18n_translation_config($reload = false) {
    static $cfg = null;
    if ($cfg !== null && !$reload) { return $cfg; }

    $engine = 'auto';
    $url    = '';
    $file   = ock_translation_config_path();

    if (file_exists($file)) {
        include $file;

        if (isset($TRANSLATION_ENGINE) && in_array($TRANSLATION_ENGINE, array('auto', 'none', 'mymemory', 'libretranslate', 'google'), true)) {
            $engine = $TRANSLATION_ENGINE;
        }
        if (isset($LIBRETRANSLATE_URL)) {
            $url = trim((string)$LIBRETRANSLATE_URL);
        }
    }

    $cfg = array('engine' => $engine, 'url' => $url);
    return $cfg;
}

/* Returns a usable URL with a scheme ("http://" is added if missing). */
function i18n_full_url($url) {
    $url = trim((string)$url);
    if ($url === '') { return ''; }
    if (stripos($url, '://') === false) { $url = 'http://' . $url; }
    return rtrim($url, '/');
}

/* The current host is pre-filled as the default LibreTranslate address */
/* (the common setup: LibreTranslate and this page run on the same box). */
function i18n_default_lt_url() {
    $host = isset($_SERVER['HTTP_HOST']) ? $_SERVER['HTTP_HOST'] : 'localhost';
    /* Strip a possible port like ":8080" from the host. */
    $host = preg_replace('/:\d+$/', '', $host);
    return 'http://' . $host . ':5000';
}

/* Is LibreTranslate reachable? The check result is cached in the session */
/* for a few minutes so it is not run on every single page view. */
function i18n_lt_available() {
    if (session_status() === PHP_SESSION_NONE) { session_start(); }

    $now   = time();
    $c     = isset($_SESSION['i18n_lt_ok']) ? $_SESSION['i18n_lt_ok'] : null;
    /* "OK" stays cached 30 minutes (the check is slow when the service
       throttles); a FAILURE is re-checked after only 20 seconds, so a
       temporary spike is not reported as an ongoing outage for long
       (the "no service available" message). */
    $ttl   = ($c && !empty($c['ok'])) ? 1800 : 20;
    if ($c && ($now - $c['t']) < $ttl) {
        return !empty($c['ok']);
    }

    $cfg = i18n_translation_config();
    $url = i18n_full_url($cfg['url']);
    if ($url === '') { $url = 'http://localhost:5000'; }

    /* LibreTranslate answers on "/languages" with a JSON list. */
    $res  = i18n_http_get($url . '/languages');
    $ok   = false;
    if ($res['ok']) {
        $j = json_decode($res['body'], true);
        $ok = is_array($j);
    }

    $_SESSION['i18n_lt_ok'] = array('t' => $now, 'ok' => $ok);
    return $ok;
}

/* Is MyMemory reachable? Same caching trick: a tiny real query also proves
   that the service really answers. Result is cached in the session. */
function i18n_mymemory_available() {
    if (session_status() === PHP_SESSION_NONE) { session_start(); }

    $now   = time();
    $c     = isset($_SESSION['i18n_mm_ok']) ? $_SESSION['i18n_mm_ok'] : null;
    $ttl   = ($c && !empty($c['ok'])) ? 1800 : 20;
    if ($c && ($now - $c['t']) < $ttl) {
        return !empty($c['ok']);
    }

    $url = 'https://api.mymemory.translated.net/get?q=Hello&langpair=en|de';
    $res = i18n_http_get($url);
    $ok  = false;
    if ($res['ok']) {
        $j  = json_decode($res['body'], true);
        $ok = isset($j['responseData']['translatedText']);
    }

    $_SESSION['i18n_mm_ok'] = array('t' => $now, 'ok' => $ok);
    return $ok;
}

/* Is Google Cloud Translate reachable? Cache in the session like the
   other two checks. A tiny query also proves the endpoint really works. */
function i18n_google_available() {
    if (session_status() === PHP_SESSION_NONE) { session_start(); }

    $now   = time();
    $c     = isset($_SESSION['i18n_gg_ok']) ? $_SESSION['i18n_gg_ok'] : null;
    $ttl   = ($c && !empty($c['ok'])) ? 1800 : 20;
    if ($c && ($now - $c['t']) < $ttl) {
        return !empty($c['ok']);
    }

    $url = 'https://translate.googleapis.com/translate_a/single?client=gtx&sl=en&tl=de&dt=t&q=Hello';
    $res = i18n_http_get($url);
    $ok  = false;
    if ($res['ok']) {
        $j  = json_decode($res['body'], true);
        $ok = is_array($j) && isset($j[0][0][0]);
    }

    $_SESSION['i18n_gg_ok'] = array('t' => $now, 'ok' => $ok);
    return $ok;
}

/* Is a single engine reachable? Central helper used by the status bar. */
function i18n_service_reachable($svc) {
    if ($svc === 'libretranslate') { return i18n_lt_available(); }
    if ($svc === 'mymemory')       { return i18n_mymemory_available(); }
    if ($svc === 'google')         { return i18n_google_available(); }
    return false;
}

/* Status for the translation-tab status bar:
     mode    – the configured engine (auto / libretranslate / mymemory /
               google / none)
     service – which service is currently in use (null on error / none)
     error   – true when no service is available and the page falls back
               to English                                           */
function i18n_service_status() {
    $cfg   = i18n_translation_config();
    $mode  = $cfg['engine'];

    /* "No Translation": nothing is active. */
    if ($mode === 'none') {
        return array('mode' => 'none', 'service' => null, 'error' => false);
    }

    /* "Automatic": show the first reachable service of the fallback chain. */
    if ($mode === 'auto') {
        foreach (array('libretranslate', 'mymemory', 'google') as $svc) {
            if (i18n_service_reachable($svc)) {
                return array('mode' => 'auto', 'service' => $svc, 'error' => false);
            }
        }
        return array('mode' => 'auto', 'service' => null, 'error' => true);
    }

    /* Fixed mode: show whether exactly THIS service is reachable. */
    $ok = i18n_service_reachable($mode);
    return array('mode' => $mode, 'service' => $ok ? $mode : null, 'error' => !$ok);
}

/* Decides which engine to use for the automatic translations. */
function i18n_detect_engine() {
    $cfg = i18n_translation_config();

    if ($cfg['engine'] === 'none')          { return 'none'; }
    if ($cfg['engine'] === 'mymemory')      { return 'mymemory'; }
    if ($cfg['engine'] === 'libretranslate'){ return 'libretranslate'; }
    if ($cfg['engine'] === 'google')        { return 'google'; }

    /* "auto" (default): LibreTranslate if reachable, otherwise MyMemory.
       If none of the engines can be reached, the pages automatically fall
       back to "none" (English only – see i18n_translate_one + i18n_strings). */
    return i18n_lt_available() ? 'libretranslate' : 'mymemory';
}

/* ------------------------------------------------------------------ */
/*  Small HTTP helpers (try cURL, fall back to file_get_contents).     */
/* ------------------------------------------------------------------ */

function i18n_http_get($url) {
    /* A browser-like user agent: some services answer politely only to
       a recognisable client (Google returns HTTP 429 to curl without
       one, even from browsers it stays stricter). */
    $ua = 'Mozilla/5.0 (X11; Linux x86_64) Gecko/20100101 Firefox/128.0';
    /* 20 sec per request. MyMemory is fast when it wants to be, but it
       also throttles and then needs 15 sec and more – a shorter limit
       cuts the answer off and wrongly reports "no service available".
       A dead service fails fast via the 3 sec connect timeout, and
       failures are re-checked after just 2 minutes (see the
       *_available functions). */
    $to = 20;

    if (function_exists('curl_init')) {
        $result = array('ok' => false, 'body' => '');
        for ($attempt = 0; $attempt < 2; $attempt++) {
            $ch = curl_init($url);
            curl_setopt_array($ch, array(
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_TIMEOUT        => $to,
                CURLOPT_CONNECTTIMEOUT => 3,
                CURLOPT_USERAGENT      => $ua,
            ));
            $body   = curl_exec($ch);
            $status = curl_getinfo($ch, CURLINFO_HTTP_CODE);
            $err    = curl_error($ch);
            curl_close($ch);
            $result = array('ok' => ($err === '' && $status >= 200 && $status < 300), 'body' => $body === false ? '' : $body);
            if ($result['ok']) { break; }
            usleep(150000);
        }
        return $result;
    }

    $ctx = stream_context_create(array('http' => array(
        'method'        => 'GET',
        'header'        => 'User-Agent: ' . $ua . "\r\n",
        'timeout'       => $to,
        'ignore_errors' => true,
    )));
    $body = @file_get_contents($url, false, $ctx);
    return array('ok'  => ($body !== false),
                 'body'=> ($body === false ? '' : $body));
}

function i18n_http_post_json($url, $payload) {
    $data = json_encode($payload);
    $ua   = 'Mozilla/5.0 (X11; Linux x86_64) Gecko/20100101 Firefox/128.0';

    if (function_exists('curl_init')) {
        $ch = curl_init($url);
        curl_setopt_array($ch, array(
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_TIMEOUT        => 8,
            CURLOPT_CONNECTTIMEOUT => 3,
            CURLOPT_USERAGENT      => $ua,
            CURLOPT_POST           => true,
            CURLOPT_POSTFIELDS     => $data,
            CURLOPT_HTTPHEADER     => array(
                'Content-Type: application/json',
                'Content-Length: ' . strlen($data),
            ),
        ));
        $body   = curl_exec($ch);
        $status = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $err    = curl_error($ch);
        curl_close($ch);
        return array('ok' => ($err === '' && $status >= 200 && $status < 300), 'body' => $body === false ? '' : $body);
    }

    $ctx = stream_context_create(array('http' => array(
        'method'        => 'POST',
        'header'        => "Content-Type: application/json\r\nUser-Agent: " . $ua . "\r\nContent-Length: " . strlen($data) . "\r\n",
        'content'       => $data,
        'timeout'       => 8,
        'ignore_errors' => true,
    )));
    $body = @file_get_contents($url, false, $ctx);
    return array('ok'  => ($body !== false),
                 'body'=> ($body === false ? '' : $body));
}

/* ------------------------------------------------------------------ */
/*  The two translation engines.                                       */
/*  (Always from English "en" into the target language.)               */
/* ------------------------------------------------------------------ */

function i18n_translate_libretranslate($text, $target, $ltUrl) {
    $res = i18n_http_post_json($ltUrl . '/translate', array(
        'q'      => $text,
        'source' => 'en',
        'target' => $target,
        'format' => 'text',
    ));
    if (!$res['ok']) { return null; }

    $j = json_decode($res['body'], true);
    if (isset($j['translatedText']) && $j['translatedText'] !== '') {
        return (string)$j['translatedText'];
    }
    return null;
}

function i18n_translate_mymemory($text, $target) {
    $url  = 'https://api.mymemory.translated.net/get'
          . '?q='  . rawurlencode($text)
          . '&langpair=en|' . rawurlencode($target);
    $res = i18n_http_get($url);
    if (!$res['ok']) { return null; }

    $j = json_decode($res['body'], true);
    /* MyMemory says "no result / limit reached": responseData is missing. */
    if (isset($j['responseData']['translatedText'])) {
        $t = trim((string)$j['responseData']['translatedText']);
        if ($t !== '') { return $t; }
    }
    return null;
}

/* Google Cloud Translate as the LAST fallback. It uses the same free
   interface as the Google Translate widget (no account, no API key). */
function i18n_translate_google($text, $target) {
    $url  = 'https://translate.googleapis.com/translate_a/single'
          . '?client=gtx&sl=en&tl=' . rawurlencode($target)
          . '&dt=t&q=' . rawurlencode($text);
    $res = i18n_http_get($url);
    if (!$res['ok']) { return null; }

    $j = json_decode($res['body'], true);
    /* The answer is nested: [[ ["translated", "original", ...], ... ], ... ]. */
    if (isset($j[0][0][0])) {
        $t = trim((string)$j[0][0][0]);
        if ($t !== '') { return $t; }
    }
    return null;
}

/* One text through the currently selected engine. */
/* Fallback chain so a translation almost always gets through:
   LibreTranslate -> MyMemory -> Google Cloud Translate.
   (MyMemory not available -> Google; see scripts/autotranslate/i18n.php.) */
function i18n_translate_one($text, $target) {
    $engine = i18n_detect_engine();
    $cfg    = i18n_translation_config();

    /* "No Translation": nothing to translate – the caller uses the English
       table directly (see i18n_strings). This is also the automatic fallback
       when every engine above failed. */
    if ($engine === 'none') { return null; }

    if ($engine === 'libretranslate') {
        $ltUrl = i18n_full_url($cfg['url']);
        if ($ltUrl === '') { $ltUrl = 'http://localhost:5000'; }
        $one = i18n_translate_libretranslate($text, $target, $ltUrl);
        if ($one !== null) { return $one; }
    }

    if ($engine !== 'google') {
        $one = i18n_translate_mymemory($text, $target);
        if ($one !== null) { return $one; }
    }

    return i18n_translate_google($text, $target);
}

/* ------------------------------------------------------------------ */
/*  Caching: one PHP file per language in the per-user "i18n-cache/".   */
/* ------------------------------------------------------------------ */

function i18n_cache_path($lang) {
    return ock_i18n_cache_dir() . '/' . preg_replace('/[^a-z0-9]/', '', $lang) . '.php';
}

function i18n_cache_write($lang, $strings) {
    $dir  = ock_i18n_cache_dir();
    if (!is_dir($dir)) {
        @mkdir($dir, 0700, true);
    }
    $php  = "<?php\n/* Made with Open Code (AI) for the world - translation cache ($lang). */\nreturn " . var_export($strings, true) . ";\n";
    return @file_put_contents(i18n_cache_path($lang), $php, LOCK_EX) !== false;
}

/* ------------------------------------------------------------------ */
/*  The main lookup: return the translated table for the current page. */
/* ------------------------------------------------------------------ */

function i18n_strings() {
    static $cache = null;
    if ($cache !== null) { return $cache; }

    global $I18N_EN, $I18N_DE;

    $lang = i18n_lang();

    if ($lang === 'en') { return $cache = $I18N_EN; }
    if ($lang === 'de') { return $cache = $I18N_DE; }

    /* "No Translation" selected -> English only (fast, no external service).
       The same happens automatically in "auto" mode once every engine fails
       (the 3-failure rule below returns the English table = "none"). */
    if (i18n_detect_engine() === 'none') { return $cache = $I18N_EN; }

    /* 1st choice: a cached translation (if it already exists). */
    $path = i18n_cache_path($lang);
    if (file_exists($path)) {
        $loc = include $path;
        if (is_array($loc)) { return $cache = $loc; }
    }

    /* 2nd choice: translate all strings now (once per language). */
    $translated = array();
    $failures   = 0;

    foreach ($I18N_EN as $key => $enText) {
        $one = i18n_translate_one($enText, $lang);
        if ($one === null) {
            /* Give up early after a few failures -> English fallback. */
            $failures++;
            if ($failures >= 3) { return $cache = $I18N_EN; }
            $translated[$key] = $enText;
            continue;
        }
        $translated[$key] = $one;
    }

    i18n_cache_write($lang, $translated);
    return $cache = $translated;
}

/* The short translation helper used everywhere in the pages.          */
function t($key, $args = array()) {
    global $I18N_EN;
    $s = i18n_strings();

    $value = isset($s[$key]) ? $s[$key]
           : (isset($I18N_EN[$key]) ? $I18N_EN[$key] : $key);

    if (!empty($args)) {
        $value = strtr($value, $args);
    }
    return $value;
}

/* Returns the current language for the <html lang="..."> attribute.    */
function i18n_html_lang() {
    return i18n_lang();
}
