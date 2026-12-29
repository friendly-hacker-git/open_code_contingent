# Open Code Contingent

Made with Open Code (AI) for the world

> **Status: Finished** - version 1.0.0, final check passed on
> 2026-11-28 (save-bug fix included).


*This Program has* **NO COPYRIGHT** *protection and is* **FREE TO USE** *for*
*everyone!*
*Feel free to use it however you want!*

*But think of: Supporting* **this original** *and committing code to it for*
*making it better will make* **EVERYBODY** *profit.*
*To copy and improve this program just for yourself is fine too but egoistic.*




Ever wanted to be able following your Contingent usage live without
having to be logged into the Open Code Console all the time?
Ever wanted to view the contingent usage of your Open Code Server
live on from all of your plattforms you use it from?


This tool brings you all the transparency and infos you need!





## Features

- Quota and usage display straight from the console endpoints
- Go percentage bars, monthly/total usage, balance (optional with a
  session cookie)
- "Top up quota" button -> `https://opencode.ai/console/login`
- Encrypted credential storage
  - Linux: HMAC-SHA256 with 0600 files in
    `~/.config/open-code-contingent/`
  - Windows: DPAPI in the user profile
- Linux web interface with password protection, port setting and the
  security switch (local only by default; "public" unlocks the network)
- Automatic translation of the whole UI (family standard, see below)
- Windows GUI without a web server and without a password prompt
- Standard login: `admin` / `admin` - changeable in the settings

## Layout

```text
Open Code Contingent/
├── index.html                    redirect to the application
├── start-server.sh               PHP server with router, port from the settings
├── port.conf                     default port 8094
├── Contingent/                   web UI (PHP, CSS, JS)
│   ├── index.php                 quota dashboard
│   ├── login.php / logout.php
│   ├── settings/                 settings incl. saving + translation engine
│   ├── scripts/                  config, crypto, login, API, autotranslate/
│   └── assets/                   design in the Open Code console style
├── windows/                      Windows GUI (PowerShell, DPAPI) + setup
├── packaging/                    build manifest (buildall.py) + distro scripts
├── packages/                     built packages (empty until the first build)
└── project_infos/                README, LICENSE (CC0), _preview.html
```

## Quick start (Linux)

```sh
./start-server.sh          # own PHP server, port 8094
# browser: http://127.0.0.1:8094/   (login admin / admin)
```

Apache2 (web root `/var/www/html`) stays fully supported; the PHP access
guard enforces the "local only" setting there as well.

## Settings

| Tab | What it does |
| --- | --- |
| Credentials | Open Code username/password, API key, optional session cookie + the web login |
| Server | Port of the built-in PHP server (default 8094) |
| Security | "Local only" (default) vs. "public", incl. the web-app hint |
| Translation | Which service translates the UI (Automatic / LibreTranslate / MyMemory / Google / No Translation) |
| Help | Data sources + how to get the console session cookie |

## Usage notes

- Without a Go subscription Open Code provides no percentage values; the
  usage is still shown from the usage history.
- The balance needs the console session cookie - everything else works
  with the API key alone.
- No usage data is stored permanently.

## The "Made with Open Code (AI)" standard

Projects by author Open Code (AI) with co-author @FriendlyHacker follow
this self-imposed standardized norm and are therefore easily combinable:
every file starts with the "Made with Open Code (AI) for the world"
branding line, the project ships a CC0 license, the UI translation
follows the family standard and the folder structure follows the modular
project layout of this workspace. This release deliberately keeps an
Open-Code-console-inspired design - the family design chain is
intentionally not used here (the app mirrors the look of opencode.ai/console).

## License

CC0 1.0 Universal - see `LICENSE`. Author: Open Code (AI) with
@FriendlyHacker.
