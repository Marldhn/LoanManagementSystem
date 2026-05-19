<?php

// =====================================================
// BASIC SYSTEM CONFIGURATION
// =====================================================

// Project base path (ROOT folder of your project)
define('BASE_PATH', realpath(__DIR__ . '/../'));

// App folder path
define('APP_PATH', BASE_PATH . '/app');

// Views path (for loading UI files)
define('VIEW_PATH', APP_PATH . '/views');

// Public path (for assets like CSS/JS/images)
define('PUBLIC_PATH', BASE_PATH . '/public');


// =====================================================
// DATABASE CONFIGURATION
// =====================================================

define('DB_HOST', 'localhost');
define('DB_NAME', 'loanmanagement_db');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_PORT', '3306');


// =====================================================
// SITE CONFIGURATION
// =====================================================

define('SITE_NAME', 'Loan Management System');
define('BASE_URL', 'http://localhost/LoanManagementSystem/public');


// =====================================================
// TIMEZONE
// =====================================================

date_default_timezone_set('Asia/Manila');


// =====================================================
// ERROR REPORTING (DEVELOPMENT MODE)
// =====================================================

error_reporting(E_ALL);
ini_set('display_errors', 1);