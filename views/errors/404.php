<?php
$page_title = '404 - Page Not Found';
require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../../includes/header.php';
require_once __DIR__ . '/../../includes/navbar.php';
?>
<div class="container py-5 text-center">
    <h1 class="display-1 text-muted">404</h1>
    <h2>Page Not Found</h2>
    <p class="lead">The page you are looking for does not exist.</p>
    <a href="<?php echo APP_URL; ?>" class="btn btn-primary">Go Home</a>
    <a href="javascript:history.back()" class="btn btn-outline-secondary ms-2">Go Back</a>
</div>
<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
