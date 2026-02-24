@echo off
REM Helper script untuk menjalankan scripts dengan mudah di Windows
REM Usage: run-script.bat <script-name>

SET SCRIPT_DIR=scripts

IF "%1"=="" (
    echo 🔧 DPMPTSP Script Runner
    echo ========================
    echo.
    echo Usage: run-script.bat ^<script-name^>
    echo.
    echo Available scripts:
    echo.
    echo 📋 Check Scripts:
    echo   check-submission       - Check specific submission details
    echo   check-submissions      - List all submissions
    echo   check-templates        - List all permit templates
    echo.
    echo 🧪 Test Scripts:
    echo   test-activity-log      - Test activity log system
    echo   test-email             - Test email configuration (simple^)
    echo   test-email-verbose     - Test email configuration (verbose^)
    echo   test-login-flow        - Test login flow with activity log
    echo   test-monthly-trend     - Test monthly trend API
    echo   test-notification-flow - Test notification flow
    echo.
    echo 🔧 Utility Scripts:
    echo   generate-token         - Generate API token for user
    echo.
    echo 🚀 Setup Scripts:
    echo   cms-setup              - Full CMS setup (install, migrate, seed^)
    echo   cms-test               - Test all CMS API endpoints
    echo   restart-server         - Restart Laravel development server
    echo.
    echo Example:
    echo   run-script.bat check-templates
    echo   run-script.bat test-email
    echo   run-script.bat cms-setup
    echo.
    exit /b 0
)

SET SCRIPT_NAME=%1

REM Check if it's a PHP script
IF EXIST "%SCRIPT_DIR%\%SCRIPT_NAME%.php" (
    echo Running PHP script: %SCRIPT_NAME%.php
    echo ================================
    php "%SCRIPT_DIR%\%SCRIPT_NAME%.php"
    exit /b %ERRORLEVEL%
)

REM Check if it's a shell script
IF EXIST "%SCRIPT_DIR%\%SCRIPT_NAME%.sh" (
    echo Running shell script: %SCRIPT_NAME%.sh
    echo ================================
    bash "%SCRIPT_DIR%\%SCRIPT_NAME%.sh"
    exit /b %ERRORLEVEL%
)

echo ❌ Script not found: %SCRIPT_NAME%
echo Run 'run-script.bat' without arguments to see available scripts
exit /b 1
