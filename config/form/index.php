<?php
/**
 * Form Index Logic
 * Processes form input and renders the form template
 */

require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../form-builder.php';

$errors = [];
$formData = [];

// Initialize form data from field config
$fields = get_fields();
foreach ($fields as $field) {
    $formData[$field['name']] = '';
}

// Prefill form data from session when returning from confirm page via 戻る link or browser back (like Laravel old input)
if ($_SERVER['REQUEST_METHOD'] === 'GET' && isset($_SESSION['form_data'])) {
    $formData = $_SESSION['form_data'];
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Verify CSRF token
    if (!isset($_POST['csrf_token']) || $_POST['csrf_token'] !== $_SESSION['csrf_token']) {
        $errors[] = 'セキュリティトークンが無効です。';
    }
    
    // Get form data
    // foreach ($fields as $field) {
    //     $name = $field['name'];
    //     $formData[$name] = isset($_POST[$name]) ? trim($_POST[$name]) : '';
    // }
    

    foreach ($fields as $field) {
        $name = $field['name'];

        if (!isset($_POST[$name])) {
            $formData[$name] = '';
            continue;
        }

        $value = $_POST[$name];

        if (is_array($value)) {
            $formData[$name] = $value;
        } else {
            $formData[$name] = trim($value);
        }
    }
    
    // Validate form
    $errors = validate_form($formData);
    
    // If no errors, redirect to confirm page
    if (empty($errors)) {
        $_SESSION['form_data'] = $formData;
        header('Location: confirm.php');
        exit;
    }
}

// Render template with placeholders replaced
echo process_template('form-index', $formData, [
    'csrf_token' => $_SESSION['csrf_token'],
    'errors' => $errors
]);

