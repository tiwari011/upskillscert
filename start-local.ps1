# Start local PHP dev server with curl & openssl enabled so Sanity CMS works locally
$phpDir = "C:\Users\satya\AppData\Local\Microsoft\WinGet\Packages\PHP.PHP.8.3_Microsoft.Winget.Source_8wekyb3d8bbwe"
$extDir = Join-Path $phpDir "ext"

# Clear cached Sanity responses on startup so fresh edits appear immediately
$cacheDir = Join-Path $PSScriptRoot "public_html\config\cache"
if (Test-Path $cacheDir) {
    Remove-Item (Join-Path $cacheDir "*.json") -Force -ErrorAction SilentlyContinue
}

Set-Location (Join-Path $PSScriptRoot "public_html")
Write-Host "Starting UpskillsCert at http://127.0.0.1:8888/ (with Sanity CMS enabled)..." -ForegroundColor Cyan
php -d "extension_dir=$extDir" -d "extension=curl" -d "extension=openssl" -S 127.0.0.1:8888 index.php
