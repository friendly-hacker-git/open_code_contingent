# Made with Open Code (AI) for the world
Add-Type -AssemblyName System.Windows.Forms
$ErrorActionPreference = 'Stop'
$AppName = 'Open Code Contingent'
$ExeName = 'OpenCodeContingent.exe'
$UninstallName = 'OpenCodeContingent-Uninstall.ps1'
$sourceExe = Join-Path $PSScriptRoot $ExeName
$sourceUninstall = Join-Path $PSScriptRoot 'uninstall.ps1'
$installDir = Join-Path $env:LOCALAPPDATA 'Programs\Open Code Contingent'
$startMenu = Join-Path $env:APPDATA 'Microsoft\Windows\Start Menu\Programs'
$shortcutPath = Join-Path $startMenu ($AppName + '.lnk')

if (-not (Test-Path -LiteralPath $sourceExe)) {
    throw 'The application file is missing from the installation package.'
}
if (-not (Test-Path -LiteralPath $sourceUninstall)) {
    throw 'The uninstall file is missing from the installation package.'
}

New-Item -ItemType Directory -Path $installDir -Force | Out-Null
Copy-Item -LiteralPath $sourceExe -Destination (Join-Path $installDir $ExeName) -Force
Copy-Item -LiteralPath $sourceUninstall -Destination (Join-Path $installDir $UninstallName) -Force

if (-not (Test-Path -LiteralPath $startMenu)) {
    New-Item -ItemType Directory -Path $startMenu -Force | Out-Null
}

$shell = New-Object -ComObject WScript.Shell
$shortcut = $shell.CreateShortcut($shortcutPath)
$shortcut.TargetPath = Join-Path $installDir $ExeName
$shortcut.WorkingDirectory = $installDir
$shortcut.Description = 'Live quota view for Open Code'
$shortcut.Save()

$uninstallPath = Join-Path $startMenu ('Uninstall ' + $AppName + '.lnk')
$uninstallShortcut = $shell.CreateShortcut($uninstallPath)
$uninstallShortcut.TargetPath = 'powershell.exe'
$uninstallShortcut.Arguments = '-NoProfile -ExecutionPolicy Bypass -File "' + (Join-Path $installDir $UninstallName) + '"'
$uninstallShortcut.WorkingDirectory = $installDir
$uninstallShortcut.Description = 'Uninstall ' + $AppName
$uninstallShortcut.Save()

[Windows.Forms.MessageBox]::Show(
    "The application has been installed.`nStart: Start menu > $AppName`nUninstall: Start menu > Uninstall $AppName",
    $AppName,
    [Windows.Forms.MessageBoxButtons]::OK,
    [Windows.Forms.MessageBoxIcon]::Information
) | Out-Null
