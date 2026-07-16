<?php
/**
 * ============================================================
 * ADMIN FOOTER
 * Foodie3D - Premium 3D Food Ordering Platform
 * ============================================================
 */

if (!defined('FOODIE_ACCESS')) {
    require_once __DIR__ . '/../config/config.php';
}
?>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

<!-- AOS Animation -->
<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>

<!-- SweetAlert2 -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
// Initialize AOS
AOS.init({
    duration: 600,
    easing: 'ease-out',
    once: true
});

// SweetAlert2 configuration
const SwalConfig = {
    confirmButtonColor: '#ff6b35',
    cancelButtonColor: '#6c757d',
    background: '#fff',
    backdrop: 'rgba(0, 0, 0, 0.5)'
};

// Delete confirmation helper
function confirmDelete(url, itemName = 'this item') {
    Swal.fire({
        ...SwalConfig,
        title: 'Are you sure?',
        text: `You won't be able to revert ${itemName}!`,
        icon: 'warning',
        showCancelButton: true,
        confirmButtonText: 'Yes, delete it!',
        cancelButtonText: 'Cancel'
    }).then((result) => {
        if (result.isConfirmed) {
            window.location.href = url;
        }
    });
}

// Show success message
function showSuccess(message) {
    Swal.fire({
        ...SwalConfig,
        icon: 'success',
        title: 'Success!',
        text: message,
        timer: 2000,
        showConfirmButton: false
    });
}

// Show error message
function showError(message) {
    Swal.fire({
        ...SwalConfig,
        icon: 'error',
        title: 'Error!',
        text: message
    });
}

// Format currency
function formatPrice(amount) {
    return '₨' + parseFloat(amount).toLocaleString('en-PK', {
        minimumFractionDigits: 0,
        maximumFractionDigits: 2
    });
}

// Auto-hide alerts after 5 seconds
document.addEventListener('DOMContentLoaded', function() {
    const alerts = document.querySelectorAll('.alert');
    alerts.forEach(alert => {
        setTimeout(() => {
            alert.style.transition = 'opacity 0.5s ease';
            alert.style.opacity = '0';
            setTimeout(() => alert.remove(), 500);
        }, 5000);
    });
});
</script>

</body>
</html>
