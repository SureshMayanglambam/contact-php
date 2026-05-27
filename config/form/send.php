<?php
/**
 * Form Send Logic
 * Handles email sending after form confirmation
 */

require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../email-functions.php';
require_once __DIR__ . '/../form-builder.php';

// Check if form data exists in session
if (!isset($_SESSION['form_data'])) {
    header('Location: index.php');
    exit;
}

$formData = $_SESSION['form_data'];

// Process data for email (convert values to labels)
$emailData = process_email_data($formData);

// Send admin email
$adminSent = send_template_email('admin-email', $emailData);

// Send customer auto-reply email
$customerSent = send_template_email('customer-email', $emailData);

// Clear form data from session
unset($_SESSION['form_data']);

// Redirect to thanks page
header('Location: thanks.php');
exit;

