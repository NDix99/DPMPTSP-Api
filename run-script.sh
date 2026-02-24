#!/bin/bash

# Helper script untuk menjalankan scripts dengan mudah
# Usage: ./run-script.sh <script-name>

SCRIPT_DIR="scripts"

if [ -z "$1" ]; then
    echo "🔧 DPMPTSP Script Runner"
    echo "========================"
    echo ""
    echo "Usage: ./run-script.sh <script-name>"
    echo ""
    echo "Available scripts:"
    echo ""
    echo "📋 Check Scripts:"
    echo "  check-submission       - Check specific submission details"
    echo "  check-submissions      - List all submissions"
    echo "  check-templates        - List all permit templates"
    echo ""
    echo "🧪 Test Scripts:"
    echo "  test-activity-log      - Test activity log system"
    echo "  test-email             - Test email configuration (simple)"
    echo "  test-email-verbose     - Test email configuration (verbose)"
    echo "  test-login-flow        - Test login flow with activity log"
    echo "  test-monthly-trend     - Test monthly trend API"
    echo "  test-notification-flow - Test notification flow"
    echo ""
    echo "🔧 Utility Scripts:"
    echo "  generate-token         - Generate API token for user"
    echo ""
    echo "🚀 Setup Scripts:"
    echo "  cms-setup              - Full CMS setup (install, migrate, seed)"
    echo "  cms-test               - Test all CMS API endpoints"
    echo "  restart-server         - Restart Laravel development server"
    echo ""
    echo "Example:"
    echo "  ./run-script.sh check-templates"
    echo "  ./run-script.sh test-email"
    echo "  ./run-script.sh cms-setup"
    echo ""
    exit 0
fi

SCRIPT_NAME=$1

# Check if it's a PHP script
if [ -f "$SCRIPT_DIR/$SCRIPT_NAME.php" ]; then
    echo "Running PHP script: $SCRIPT_NAME.php"
    echo "================================"
    php "$SCRIPT_DIR/$SCRIPT_NAME.php"
    exit $?
fi

# Check if it's a shell script
if [ -f "$SCRIPT_DIR/$SCRIPT_NAME.sh" ]; then
    echo "Running shell script: $SCRIPT_NAME.sh"
    echo "================================"
    bash "$SCRIPT_DIR/$SCRIPT_NAME.sh"
    exit $?
fi

echo "❌ Script not found: $SCRIPT_NAME"
echo "Run './run-script.sh' without arguments to see available scripts"
exit 1
