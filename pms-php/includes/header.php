<?php
if (!defined('ROOT_PATH')) {
    define('ROOT_PATH', dirname(__DIR__));
}
require_once ROOT_PATH . '/config/environment.php';
requireLogin();
$currentUser = getCurrentUser();

// Compute web root URL (project folder relative to document root).
// This will resolve to something like "/id-login-admin" so asset links work
// from any module path.
$projectRootFs = dirname(ROOT_PATH); // e.g. c:\xampp\htdocs\id-login-admin
$webRootUrl = str_replace('\\', '/', str_replace($_SERVER['DOCUMENT_ROOT'], '', $projectRootFs));
if ($webRootUrl === '') {
    $webRootUrl = '';
} elseif ($webRootUrl[0] !== '/') {
    $webRootUrl = '/' . $webRootUrl;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($pageTitle) ? $pageTitle . ' - ' : ''; ?><?php echo APP_NAME; ?></title>
    
    <!-- Bootstrap (CDN) -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Custom CSS (project-level /css folder) -->
    <link href="<?php echo $webRootUrl; ?>/css/style.css" rel="stylesheet">
    <link href="<?php echo $webRootUrl; ?>/css/responsive.css" rel="stylesheet">
    
    <!-- Favicon (optional - place favicon.ico in project root if you have one) -->
    <link rel="icon" href="<?php echo $webRootUrl; ?>/favicon.ico">
</head>
<body>
    <!-- Top Navigation -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary">
        <div class="container-fluid">
            <a class="navbar-brand" href="<?php echo APP_URL; ?>/modules/dashboard/index.php">
                <i class="fas fa-pills"></i> <?php echo APP_NAME; ?>
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" id="userDropdown" role="button" data-bs-toggle="dropdown">
                            <i class="fas fa-user-circle"></i> <?php echo htmlspecialchars($currentUser['full_name']); ?>
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end">
                            <li><a class="dropdown-item" href="<?php echo APP_URL; ?>/modules/auth/profile.php"><i class="fas fa-user"></i> Profile</a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li><a class="dropdown-item" href="<?php echo APP_URL; ?>/modules/auth/logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
                        </ul>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container-fluid">
        <div class="row">
            <!-- Sidebar -->
            <?php include ROOT_PATH . '/includes/sidebar.php'; ?>
            
            <!-- Main Content -->
            <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4">
                <div class="content-wrapper">
                    <?php getFlash(); ?>
