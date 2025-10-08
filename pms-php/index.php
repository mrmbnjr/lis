<?php
/**
 * PMS-PHP Main Entry Point
 * Pharmacy Management System
 */

// require environment using __DIR__ (don't redefine ROOT_PATH here)
require_once __DIR__ . '/config/environment.php';

// Redirect to login if not authenticated
if (!isLoggedIn()) {
    redirect(APP_URL . '/modules/auth/login.php');
} else {
    redirect(APP_URL . '/modules/dashboard/index.php');
}