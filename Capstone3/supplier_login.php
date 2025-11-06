<?php
// Set session name BEFORE including config.php (which includes security.php)
session_name('supplier_session');
// Configure secure session settings before starting
require_once 'security.php';
configureSecureSession();
session_start();
require_once 'config.php';
require_once 'includes/auth_functions.php';
require_once 'includes/error_modal.php';
require_once 'includes/login_form.php';

$error = '';
$username = '';

// Redirect if already logged in
if (isLoggedIn()) {
    if (isManager()) {
        redirect('dashboard.php');
    } else {
        redirect('supplier_dashboard.php');
    }
}

// Process login form
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Verify CSRF token
    if (!isset($_POST['csrf_token']) || !verifyCSRFToken($_POST['csrf_token'])) {
        $error = "Security validation failed. Please try again.";
    } else {
        $username = sanitizeInput($_POST['username'] ?? '', 'string');
        $result = processLogin('supplier', 'supplier_dashboard.php', 'supplier', 'Supplier logged in');
        if (!$result['success']) {
            $error = $result['error'];
        }
        // If successful, redirect() is called in processLogin, so we won't reach here
    }
}
?>

<?php
renderLoginForm(
    'Supplier Login',
    'Supplier Login',
    $username,
    $error,
    'For managers',
    'login.php'
);
?>