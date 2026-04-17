@echo off
setlocal enabledelayedexpansion

echo.
echo ======================================
echo  Hospital Management System - Setup
echo ======================================
echo.
echo This will initialize MySQL database.
echo.

set /p MYSQL_PASS="Enter your MySQL root password (press ENTER if no password): "

if "!MYSQL_PASS!"=="" (
    set MYSQL_PASS_ARG=
    echo Using root with NO PASSWORD
) else (
    set MYSQL_PASS_ARG=-p!MYSQL_PASS!
    echo Using root WITH PASSWORD
)

echo.
echo Importing database schema...
mysql -u root !MYSQL_PASS_ARG! < "sql/hms.sql"

if %ERRORLEVEL% EQU 0 (
    echo.
    echo ======================================
    echo Database setup completed successfully!
    echo ======================================
    echo.
    
    REM Update config.php
    powershell -NoProfile -Command $content = Get-Content 'includes/config.php' -Raw; $content = $content -replace "define\('DB_PASS','[^']*'\)", \"define('DB_PASS','!MYSQL_PASS!')\"; Set-Content 'includes/config.php' $content
    
    echo.
    echo Open your browser to: http://localhost:8000/index.php
    echo.
    echo Demo Credentials:
    echo   Admin: admin@hms.test / admin123
    echo   Doctor: karthik@hms.test / doctor123
    echo   Patient: anjan@hms.test / user123
    echo.
    pause
) else (
    echo.
    echo ERROR: Failed to import database!
    echo Please verify:
    echo   1. MySQL is running (MySQL80 service)
    echo   2. Correct root password was entered
    echo   3. The sql/hms.sql file exists
    echo.
    pause
    exit /b 1
)
