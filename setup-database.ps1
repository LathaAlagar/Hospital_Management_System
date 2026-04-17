Param(
    [string]$MySQLPass = ""
)

Write-Output "`n========================================`n Hospital Management System - Setup`n========================================"

if ([string]::IsNullOrEmpty($MySQLPass)) {
    Write-Output "`nEnter your MySQL root password (press ENTER for no password): " -NoNewline
    $MySQLPass = Read-Host
}

if ([string]::IsNullOrEmpty($MySQLPass)) {
    Write-Output "Using root with NO PASSWORD"
    $cmd = "mysql -u root"
} else {
    Write-Output "Using root WITH PASSWORD"
    $cmd = "mysql -u root -p$MySQLPass"
}

Write-Output "`nImporting database schema from sql/hms.sql..."

try {
    Get-Content "sql/hms.sql" | Invoke-Expression
    & cmd /c "$cmd < sql/hms.sql"
    if ($LASTEXITCODE -eq 0) {
        Write-Output "`n========================================`nDatabase setup completed successfully!`n========================================"
        
        # Update config.php with the password
        $iniPath = "includes/config.php"
        $content = Get-Content $iniPath -Raw
        $content = $content -replace "define\('DB_PASS','[^']*'\)", "define('DB_PASS','$MySQLPass')"
        Set-Content $iniPath $content
        
        Write-Output "`nOpen your browser to: http://localhost:8000/index.php`n"
        Write-Output "Demo Credentials:`n  Admin: admin@hms.test / admin123`n  Doctor: karthik@hms.test / doctor123`n  Patient: anjan@hms.test / user123`n"
    } else {
        Write-Error "Failed to import database. Verify MySQL password and that MySQL80 service is running."
    }
} catch {
    Write-Error "Error: $_"
}
