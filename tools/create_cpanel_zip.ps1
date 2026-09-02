# ============================================================================
# Vision Jeunesse Nouvelle — Lightning Fast cPanel Zip Packager
# ============================================================================

$sourceDir = "c:\xampp\htdocs\vjn-php"
$zipFile = "$sourceDir\vjn-cpanel-deployment.zip"
$tempDir = "$sourceDir\cpanel_staging"

Write-Host "Creating clean staging directory: $tempDir"
if (Test-Path $tempDir) {
    Remove-Item -Recurse -Force $tempDir
}
New-Item -ItemType Directory -Path $tempDir | Out-Null

# Directories to copy
$dirs = @('config', 'database', 'includes', 'locales', 'logs', 'public', 'repositories', 'services', 'uploads')
foreach ($d in $dirs) {
    $src = "$sourceDir\$d"
    $dest = "$tempDir\$d"
    if (Test-Path $src) {
        Write-Host "Copying directory: $d..."
        Copy-Item -Recurse -Path $src -Destination $dest
    }
}

# Root files to copy
Write-Host "Copying root files..."
Copy-Item "$sourceDir\index.php" "$tempDir\index.php"
Copy-Item "$sourceDir\.htaccess.production" "$tempDir\.htaccess"
Copy-Item "$sourceDir\.env.production.example" "$tempDir\.env.example"
Copy-Item "$sourceDir\CPANEL_DEPLOYMENT_GUIDE.md" "$tempDir\CPANEL_DEPLOYMENT_GUIDE.md"

# Ensure empty logs directory has placeholder
if (!(Test-Path "$tempDir\logs")) {
    New-Item -ItemType Directory -Path "$tempDir\logs" | Out-Null
}
New-Item -ItemType File -Path "$tempDir\logs\.gitkeep" -Force | Out-Null

# Clean any unwanted files from staging
Get-ChildItem -Path $tempDir -Recurse -Filter ".DS_Store" | Remove-Item -Force
Get-ChildItem -Path $tempDir -Recurse -Filter "Thumbs.db" | Remove-Item -Force
if (Test-Path "$tempDir\scratch") {
    Remove-Item -Recurse -Force "$tempDir\scratch"
}

# Create Zip Archive using native Windows tar (instantaneous)
if (Test-Path $zipFile) {
    Remove-Item -Force $zipFile
}

Write-Host "Compressing archive to $zipFile with tar.exe..."
Push-Location $tempDir
tar.exe -a -c -f $zipFile * .htaccess .env.example
Pop-Location

# Remove staging folder
Remove-Item -Recurse -Force $tempDir

$zipItem = Get-Item $zipFile
$sizeMb = [math]::Round($zipItem.Length / 1MB, 2)

Write-Host "`n[SUCCESS] cPanel deployment package created successfully!" -ForegroundColor Green
Write-Host "Archive: $zipFile"
Write-Host "Size   : $sizeMb MB"
