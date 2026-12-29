# Made with Open Code (AI) for the world
Add-Type -AssemblyName System.Windows.Forms
Add-Type -AssemblyName System.Drawing
Add-Type -AssemblyName System.Security

$ErrorActionPreference = 'Stop'
$AppName = 'Open Code Contingent'
$LoginUrl = 'https://opencode.ai/console/login'
$DataDir = Join-Path $env:LOCALAPPDATA 'Open Code Contingent'
$CredPath = Join-Path $DataDir 'credentials.dat'
$Entropy = [Text.Encoding]::UTF8.GetBytes('OpenCodeContingent-v1')
$Mask = '****************'

function Test-LightTheme {
    try {
        $key = Get-ItemProperty -Path 'HKCU:\Software\Microsoft\Windows\CurrentVersion\Themes\Personalize' -ErrorAction Stop
        return ([int]$key.AppsUseLightTheme) -eq 1
    } catch {
        return $false
    }
}

$lightTheme = Test-LightTheme
if ($lightTheme) {
    $script:BgColor = [Drawing.Color]::FromArgb(250, 250, 250)
    $script:PanelColor = [Drawing.Color]::FromArgb(255, 255, 255)
    $script:RuleColor = [Drawing.Color]::FromArgb(214, 214, 214)
    $script:TextColor = [Drawing.Color]::FromArgb(22, 22, 22)
} else {
    $script:BgColor = [Drawing.Color]::FromArgb(12, 12, 12)
    $script:PanelColor = [Drawing.Color]::FromArgb(22, 22, 22)
    $script:RuleColor = [Drawing.Color]::FromArgb(70, 70, 70)
    $script:TextColor = [Drawing.Color]::FromArgb(250, 250, 250)
}

function Ensure-DataDir {
    if (-not (Test-Path -LiteralPath $DataDir)) {
        New-Item -ItemType Directory -Path $DataDir -Force | Out-Null
    }
}

function Protect-Text([string]$Text) {
    $bytes = [Text.Encoding]::UTF8.GetBytes($Text)
    $protected = [Security.Cryptography.ProtectedData]::Protect($bytes, $Entropy, [Security.Cryptography.DataProtectionScope]::CurrentUser)
    return [Convert]::ToBase64String($protected)
}

function Unprotect-Text([string]$Blob) {
    try {
        $bytes = [Convert]::FromBase64String($Blob)
        $plain = [Security.Cryptography.ProtectedData]::Unprotect($bytes, $Entropy, [Security.Cryptography.DataProtectionScope]::CurrentUser)
        return [Text.Encoding]::UTF8.GetString($plain)
    } catch {
        return ''
    }
}

function Load-Credentials {
    Ensure-DataDir
    if (-not (Test-Path -LiteralPath $CredPath)) {
        return @{ api_key = ''; username = ''; password = ''; cookie = '' }
    }
    $raw = Unprotect-Text ([IO.File]::ReadAllText($CredPath))
    if ([string]::IsNullOrWhiteSpace($raw)) {
        return @{ api_key = ''; username = ''; password = ''; cookie = '' }
    }
    $data = $raw | ConvertFrom-Json
    return @{
        api_key = [string]$data.api_key
        username = [string]$data.username
        password = [string]$data.password
        cookie = [string]$data.cookie
    }
}

function Save-Credentials([hashtable]$Values) {
    Ensure-DataDir
    $json = @{
        api_key = [string]$Values.api_key
        username = [string]$Values.username
        password = [string]$Values.password
        cookie = [string]$Values.cookie
    } | ConvertTo-Json -Compress
    [IO.File]::WriteAllText($CredPath, (Protect-Text $json))
    if (Get-Command icacls -ErrorAction SilentlyContinue) {
        try {
            & icacls $CredPath /inheritance:r /grant "$($env:USERNAME):F" | Out-Null
        } catch {
        }
    }
}

function Invoke-OCApi([string]$Url, [string]$Key, [string]$Cookie) {
    $headers = @{ Authorization = "Bearer $Key"; Accept = 'application/json' }
    if (-not [string]::IsNullOrWhiteSpace($Cookie)) {
        $headers['Cookie'] = "auth=$Cookie"
    }
    try {
        $data = Invoke-RestMethod -Uri $Url -Headers $headers -TimeoutSec 20
        return @{ ok = $true; status = 200; data = $data }
    } catch {
        $status = 0
        if ($_.Exception.Response) {
            $status = [int]$_.Exception.Response.StatusCode
        }
        return @{ ok = $false; status = $status; data = $null }
    }
}

function Get-Quota([hashtable]$Creds) {
    $key = [string]$Creds.api_key
    $cookie = [string]$Creds.cookie
    $result = @{
        api_ok = $false; models = 0; go = @(); go_note = ''
        month_cost = 0.0; month_requests = 0; month_tokens = 0
        total_cost = 0.0; total_requests = 0
        balance = $null; balance_note = ''
    }
    if ([string]::IsNullOrWhiteSpace($key)) {
        $result.go_note = 'Please store an API key first.'
        $result.balance_note = 'No API key stored.'
        return $result
    }

    $models = Invoke-OCApi 'https://opencode.ai/zen/v1/models' $key ''
    if ($models.ok) {
        $result.api_ok = $true
        $result.models = @($models.data.data).Count
    }

    $go = Invoke-OCApi 'https://opencode.ai/zen/go/v1/usage' $key ''
    if ($go.ok -and $go.data.usage) {
        foreach ($item in @(@{ name = '5 hours'; data = $go.data.usage.rolling },
                            @{ name = 'week'; data = $go.data.usage.weekly },
                            @{ name = 'month'; data = $go.data.usage.monthly })) {
            $percent = 0
            if ($item.data -and $item.data.percent) { $percent = [int]$item.data.percent }
            $result.go += @{ label = $item.name; percent = $percent }
        }
        $result.go_note = 'The Go quota is active.'
    } elseif ($go.status -eq 403) {
        $result.go_note = 'No Go subscription active.'
    } else {
        $result.go_note = "Go unavailable ($($go.status))."
    }

    $summary = Invoke-OCApi 'https://opencode.ai/console/api/usage/summary' $key ''
    if ($summary.ok) {
        $result.total_cost = [double]$summary.data.totalCostMicroCents / 100000000
        $result.total_requests = [int]$summary.data.totalRequests
    }

    $daily = Invoke-OCApi 'https://opencode.ai/console/api/usage/cost-by-day' $key ''
    if ($daily.ok) {
        $month = [DateTime]::UtcNow.ToString('yyyy-MM')
        foreach ($day in @($daily.data)) {
            if (-not $day.date -or -not ([string]$day.date).StartsWith($month)) { continue }
            $result.month_cost += [double]$day.totalCostMicroCents / 100000000
            $result.month_requests += [int]$day.totalRequests
            $result.month_tokens += [int]$day.totalTokens
        }
    }

    if (-not [string]::IsNullOrWhiteSpace($cookie)) {
        $billing = Invoke-OCApi 'https://opencode.ai/console/api/billing/status' $key $cookie
        if ($billing.ok) {
            $result.balance = [double]$billing.data.balanceMicroCents / 100000000
            $result.balance_note = 'From the console session.'
        } else {
            $result.balance_note = "Session invalid ($($billing.status))."
        }
    } else {
        $result.balance_note = 'Only visible with a console session.'
    }
    return $result
}

function New-Label([string]$Text, [int]$X, [int]$Y, [int]$Width, [int]$Height, [int]$Size = 12, [bool]$Mono = $true) {
    $label = New-Object Windows.Forms.Label
    $label.Text = $Text
    $label.Location = New-Object Drawing.Point($X, $Y)
    $label.Size = New-Object Drawing.Size($Width, $Height)
    if ($Mono) { $label.Font = New-Object Drawing.Font('Consolas', $Size) }
    else { $label.Font = New-Object Drawing.Font('Segoe UI', $Size) }
    $label.ForeColor = $script:TextColor
    return $label
}

function New-Button([string]$Text, [int]$X, [int]$Y, [int]$Width, [int]$Height) {
    $button = New-Object Windows.Forms.Button
    $button.Text = $Text
    $button.Location = New-Object Drawing.Point($X, $Y)
    $button.Size = New-Object Drawing.Size($Width, $Height)
    $button.BackColor = $script:PanelColor
    $button.ForeColor = $script:TextColor
    $button.FlatStyle = [Windows.Forms.FlatStyle]::Flat
    $button.FlatAppearance.BorderColor = $script:RuleColor
    $button.Font = New-Object Drawing.Font('Consolas', 11)
    return $button
}

function New-TextBox([int]$X, [int]$Y, [int]$Width, [bool]$Secret = $false) {
    $box = New-Object Windows.Forms.TextBox
    $box.Location = New-Object Drawing.Point($X, $Y)
    $box.Size = New-Object Drawing.Size($Width, 25)
    $box.BackColor = $script:BgColor
    $box.ForeColor = $script:TextColor
    $box.BorderStyle = [Windows.Forms.BorderStyle]::FixedSingle
    $box.Font = New-Object Drawing.Font('Consolas', 11)
    $box.UseSystemPasswordChar = $Secret
    return $box
}

$credentials = Load-Credentials
$main = New-Object Windows.Forms.Form
$main.Text = $AppName
$main.Size = New-Object Drawing.Size(680, 690)
$main.StartPosition = [Windows.Forms.FormStartPosition]::CenterScreen
$main.BackColor = $script:BgColor
$main.ForeColor = $script:TextColor

$main.Controls.Add((New-Label 'OPEN CODE / ACCOUNT' 24 18 400 22 12))
$main.Controls.Add((New-Label 'Your quota' 24 46 500 42 26))
$statusLabel = New-Label 'Status: not checked yet' 24 96 620 20 11
$main.Controls.Add($statusLabel)

$main.Controls.Add((New-Label 'GO QUOTA' 24 136 300 20 12))
$barLabels = @()
$bars = @()
for ($i = 0; $i -lt 3; $i++) {
    $name = @('5 hours', 'week', 'month')[$i]
    $main.Controls.Add((New-Label $name 24 (166 + $i * 46) 130 20 11))
    $pct = New-Label '0 %' 540 (166 + $i * 46) 90 20 11
    $main.Controls.Add($pct)
    $barLabels += $pct
    $bar = New-Object Windows.Forms.ProgressBar
    $bar.Location = New-Object Drawing.Point(160, 166 + $i * 46)
    $bar.Size = New-Object Drawing.Size(370, 16)
    $bar.Minimum = 0
    $bar.Maximum = 100
    $bar.Style = [Windows.Forms.ProgressBarStyle]::Continuous
    $main.Controls.Add($bar)
    $bars += $bar
}
$goNote = New-Label '' 24 304 620 22 11
$main.Controls.Add($goNote)

$main.Controls.Add((New-Label 'USAGE' 24 346 300 20 12))
$monthLabel = New-Label 'This month: -' 24 376 620 24 14
$totalLabel = New-Label 'Total: -' 24 406 620 24 14
$detailLabel = New-Label 'Requests: -   Tokens: -   Models: -' 24 436 620 22 11
$balanceLabel = New-Label 'Balance: -' 24 472 620 24 14
$main.Controls.Add($monthLabel)
$main.Controls.Add($totalLabel)
$main.Controls.Add($detailLabel)
$main.Controls.Add($balanceLabel)

$refreshButton = New-Button 'Refresh' 24 530 150 38
$topupButton = New-Button 'Top up quota' 186 530 210 38
$settingsButton = New-Button 'Credentials' 408 530 150 38
$exitButton = New-Button 'Exit' 570 530 86 38
$main.Controls.Add($refreshButton)
$main.Controls.Add($topupButton)
$main.Controls.Add($settingsButton)
$main.Controls.Add($exitButton)
$main.Controls.Add((New-Label 'Made with Open Code (AI) for the world' 24 610 500 20 10))

function Update-View {
    $data = Get-Quota $script:credentials
    $script:statusLabel.Text = if ($data.api_ok) { 'Status: API connected' } else { 'Status: API not connected' }
    $script:goNote.Text = [string]$data.go_note
    for ($i = 0; $i -lt 3; $i++) {
        $value = 0
        if ($i -lt @($data.go).Count) { $value = [int]$data.go[$i].percent }
        if ($value -gt 100) { $value = 100 }
        $script:bars[$i].Value = $value
        $script:barLabels[$i].Text = "$value %"
    }
    $script:monthLabel.Text = 'This month: $' + $data.month_cost.ToString('0.00')
    $script:totalLabel.Text = 'Total: $' + $data.total_cost.ToString('0.00')
    $script:detailLabel.Text = "Requests: $($data.month_requests)   Tokens: $($data.month_tokens)   Models: $($data.models)"
    if ($null -ne $data.balance) {
        $script:balanceLabel.Text = 'Balance: $' + $data.balance.ToString('0.00')
    } else {
        $script:balanceLabel.Text = "Balance: - ($($data.balance_note))"
    }
}

function Show-Settings {
    param([switch]$FirstRun)
    $form = New-Object Windows.Forms.Form
    $form.Text = 'Credentials'
    $form.Size = New-Object Drawing.Size(520, 380)
    $form.StartPosition = [Windows.Forms.FormStartPosition]::CenterParent
    $form.BackColor = $script:BgColor
    $form.FormBorderStyle = [Windows.Forms.FormBorderStyle]::FixedDialog
    $form.Controls.Add((New-Label 'OPEN CODE / CREDENTIALS' 22 16 460 22 12))
    $form.Controls.Add((New-Label 'Everything is stored encrypted.' 22 44 460 22 11 $false))

    $fields = @(
        @{ key = 'username'; label = 'Username'; y = 86; secret = $false },
        @{ key = 'password'; label = 'Password'; y = 134; secret = $true },
        @{ key = 'api_key'; label = 'API key'; y = 182; secret = $true },
        @{ key = 'cookie'; label = 'Session cookie (optional)'; y = 230; secret = $true }
    )
    $boxes = @{}
    foreach ($field in $fields) {
        $form.Controls.Add((New-Label $field.label 22 ($field.y - 20) 460 18 11))
        $box = New-TextBox 22 $field.y 460 $field.secret
        $existing = [string]$script:credentials[$field.key]
        if ($existing -ne '') { $box.Text = $Mask }
        $boxes[$field.key] = $box
        $form.Controls.Add($box)
    }

    $save = New-Button 'Save' 22 286 130 36
    $cancel = New-Button 'Cancel' 164 286 130 36
    $form.Controls.Add($save)
    $form.Controls.Add($cancel)
    $save.add_Click({
        foreach ($field in $fields) {
            $text = $boxes[$field.key].Text
            if ($text -ne $Mask -and -not [string]::IsNullOrWhiteSpace($text)) {
                $script:credentials[$field.key] = $text
            }
        }
        Save-Credentials $script:credentials
        $form.DialogResult = [Windows.Forms.DialogResult]::OK
        $form.Close()
    })
    $cancel.add_Click({
        $form.DialogResult = [Windows.Forms.DialogResult]::Cancel
        $form.Close()
    })
    $result = $form.ShowDialog($main)
    if ($result -eq [Windows.Forms.DialogResult]::OK) {
        Update-View
    }
    if ($FirstRun -and $result -ne [Windows.Forms.DialogResult]::OK) {
        $main.Close()
    }
}

$refreshButton.add_Click({ Update-View })
$topupButton.add_Click({ Start-Process $LoginUrl })
$settingsButton.add_Click({ Show-Settings })
$exitButton.add_Click({ $main.Close() })

if ([string]::IsNullOrWhiteSpace([string]$credentials.api_key)) {
    Show-Settings -FirstRun
}
Update-View
[Windows.Forms.Application]::Run($main)
