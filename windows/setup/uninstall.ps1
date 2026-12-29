# Made with Open Code (AI) for the world
Add-Type -AssemblyName System.Windows.Forms
$ErrorActionPreference = 'Stop'
$AppName = 'Open Code Contingent'
$installDir = Join-Path $env:LOCALAPPDATA 'Programs\Open Code Contingent'
$startMenu = Join-Path $env:APPDATA 'Microsoft\Windows\Start Menu\Programs'
$shortcuts = @(
    (Join-Path $startMenu ($AppName + '.lnk')),
    (Join-Path $startMenu ('Uninstall ' + $AppName + '.lnk'))
)

$answer = [Windows.Forms.MessageBox]::Show(
    "Remove $AppName and its Start menu entries?`nStored credentials are kept.",
    'Uninstall ' + $AppName,
    [Windows.Forms.MessageBoxButtons]::YesNo,
    [Windows.Forms.MessageBoxIcon]::Question
)
if ($answer -ne [Windows.Forms.DialogResult]::Yes) {
    return
}

foreach ($path in $shortcuts) {
    if (Test-Path -LiteralPath $path) {
        Remove-Item -LiteralPath $path -Force
    }
}
if (Test-Path -LiteralPath $installDir) {
    Remove-Item -LiteralPath $installDir -Recurse -Force
}

[Windows.Forms.MessageBox]::Show(
    "$AppName has been removed.`nCredentials stay in LOCALAPPDATA.",
    $AppName,
    [Windows.Forms.MessageBoxButtons]::OK,
    [Windows.Forms.MessageBoxIcon]::Information
) | Out-Null
