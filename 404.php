<?php
$pageTitle = 'Page Not Found';
require_once 'includes/header.php';
?>

<div class="error-page">
    <div class="error-card">
        <div class="error-code">404</div>
        <h2>Page Not Found</h2>
        <p>The page you're looking for doesn't exist or has been moved. Let's get you back on the road.</p>
        <div style="display:flex; gap:16px; justify-content:center; flex-wrap:wrap;">
            <a href="index.php" class="btn btn-primary"><i class="fas fa-home"></i> Back to Home</a>
            <a href="cars.php" class="btn btn-outline"><i class="fas fa-car"></i> Browse Cars</a>
        </div>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>
