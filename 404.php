<?php
/**
 * ============================================================
 * 404 ERROR PAGE
 * Foodie3D - Premium 3D Food Ordering Platform
 * ============================================================
 */

require_once __DIR__ . '/config/config.php';

http_response_code(404);

$page_title = 'Page Not Found';
include __DIR__ . '/includes/header.php';
?>

<section class="error-section section">
    <div class="container">
        <div class="error-card" data-aos="fade-up">
            <div class="error-code">404</div>
            <h1 class="error-title">Page Not Found</h1>
            <p class="error-text">
                Oops! The page you're looking for doesn't exist or has been moved.
            </p>
            <div class="error-actions">
                <a href="<?php echo url('index.php'); ?>" class="btn btn-primary btn-lg">
                    <i class="fas fa-home"></i> Go Home
                </a>
                <a href="<?php echo url('menu.php'); ?>" class="btn btn-secondary btn-lg">
                    <i class="fas fa-utensils"></i> Browse Menu
                </a>
            </div>
        </div>
    </div>
</section>

<style>
.error-section {
    min-height: 60vh;
    display: flex;
    align-items: center;
    justify-content: center;
}

.error-card {
    text-align: center;
    max-width: 600px;
    margin: 0 auto;
}

.error-code {
    font-size: 8rem;
    font-weight: 800;
    background: linear-gradient(135deg, #ff6b35 0%, #f7931e 100%);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
    line-height: 1;
    margin-bottom: 1rem;
}

.error-title {
    font-size: 2.5rem;
    font-weight: 700;
    margin-bottom: 1rem;
}

.error-text {
    font-size: 1.2rem;
    color: #6c757d;
    margin-bottom: 2rem;
}

.error-actions {
    display: flex;
    gap: 1rem;
    justify-content: center;
    flex-wrap: wrap;
}
</style>

<?php include __DIR__ . '/includes/footer.php'; ?>
