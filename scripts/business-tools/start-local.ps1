$ErrorActionPreference = 'Stop'

$appRoot = Split-Path -Parent $MyInvocation.MyCommand.Path
$projectRoot = Split-Path -Parent (Split-Path -Parent $appRoot)
$python = Join-Path $appRoot '.venv\Scripts\python.exe'
$environmentFile = Join-Path $projectRoot '.env.local'

if (-not (Test-Path -LiteralPath $python)) {
    throw "Python environment not found. Run: python -m venv scripts\business-tools\.venv"
}

if (-not (Test-Path -LiteralPath $environmentFile)) {
    throw ".env.local was not found at $environmentFile"
}

$apiKeyLine = Get-Content -LiteralPath $environmentFile | Where-Object { $_ -match '^BUSINESS_TOOLS_API_KEY=' } | Select-Object -Last 1
if (-not $apiKeyLine) {
    throw 'BUSINESS_TOOLS_API_KEY is missing from .env.local'
}

$apiKey = ($apiKeyLine -replace '^BUSINESS_TOOLS_API_KEY=', '').Trim().Trim('"').Trim("'")
if ($apiKey.Length -lt 32) {
    throw 'BUSINESS_TOOLS_API_KEY in .env.local must be at least 32 characters.'
}

$env:BUSINESS_TOOLS_API_KEY = $apiKey
$env:BUSINESS_TOOLS_DATA_DIR = Join-Path $projectRoot 'var\python-business-tools'
$env:BUSINESS_TOOLS_JOB_WORKERS = '2'
$env:BUSINESS_TOOLS_HOST = '127.0.0.1'
$env:BUSINESS_TOOLS_PORT = '5055'
$env:BUSINESS_TOOLS_DEBUG = '1'

& $python (Join-Path $appRoot 'app.py')
