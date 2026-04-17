Param()
$ErrorActionPreference='Stop'
$dest='D:\php'
if(-not (Test-Path $dest)){ New-Item -ItemType Directory -Path $dest | Out-Null }
$zip = Join-Path $env:TEMP 'php.zip'
$url = 'https://windows.php.net/downloads/releases/archives/php-8.2.25-Win32-vs16-x64.zip'
Write-Output "Downloading $url ..."
Invoke-WebRequest -Uri $url -OutFile $zip -UseBasicParsing -TimeoutSec 300
Write-Output "Extracting..."
Expand-Archive -LiteralPath $zip -DestinationPath $dest -Force
Remove-Item $zip -Force -ErrorAction SilentlyContinue
# Move files if inside subfolder
$sub = Get-ChildItem -Path $dest | Where-Object { $_.PSIsContainer -and (Test-Path (Join-Path $_.FullName 'php.exe')) } | Select-Object -First 1
if($sub){
    Get-ChildItem -Path (Join-Path $sub.FullName '*') -Force | Move-Item -Destination $dest -Force
    Remove-Item -Path $sub.FullName -Recurse -Force
}
# php.ini
$ini = Join-Path $dest 'php.ini'
if(-not (Test-Path $ini) -and (Test-Path (Join-Path $dest 'php.ini-development'))){
    Copy-Item (Join-Path $dest 'php.ini-development') $ini
}
$extBlock = @"
; Custom appended by setup script
extension_dir = "D:\php\ext"
extension=php_pdo_mysql.dll
extension=php_mysqli.dll
extension=php_curl.dll
extension=php_mbstring.dll
extension=php_gd.dll
extension=php_zip.dll
extension=php_openssl.dll
"@
Add-Content -Path $ini -Value $extBlock
# PATH update
$old = [Environment]::GetEnvironmentVariable('Path','User')
if($old -notlike '*D:\php*'){
    [Environment]::SetEnvironmentVariable('Path', $old + ';D:\php', 'User')
    Write-Output 'Updated user PATH'
} else { Write-Output 'PATH already contains D:\php' }
# php check
$phpExe = Join-Path $dest 'php.exe'
if(-not (Test-Path $phpExe)){ Write-Error 'php.exe not found'; exit 1 }
& $phpExe -v
# Start server
$project='D:\hospital'
if(-not (Test-Path $project)){ Write-Error 'Project folder not found'; exit 1 }
Start-Process -FilePath $phpExe -ArgumentList '-S','localhost:8000','-t',$project -WindowStyle Hidden
Write-Output 'PHP server started at http://localhost:8000'