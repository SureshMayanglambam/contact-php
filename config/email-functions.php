
<?php

require_once __DIR__ . '/../vendor/PHPMailer/src/PHPMailer.php';
require_once __DIR__ . '/../vendor/PHPMailer/src/SMTP.php';
require_once __DIR__ . '/../vendor/PHPMailer/src/Exception.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;

/**
 * Email Template Parser
 * Parses .wd template file and extracts settings + body content
 * 
 * @param string $templateFile Template filename (without extension)
 * @return array Settings and processed body
 */
function parse_email_template($templateFile) {
    $templatePath = __DIR__ . '/../templates/' . $templateFile . '.wd';
    
    if (!file_exists($templatePath)) {
        return false;
    }
    
    $content = file_get_contents($templatePath);
    $lines = explode("\n", $content);
    
    $settings = [];
    $bodyLines = [];
    $inBody = false;
    
    foreach ($lines as $line) {
        // Check for settings at the beginning (before content starts)
        if (preg_match('/^送信先:\s*(.+)$/', $line, $matches)) {
            $settings['to'] = $matches[1];
            continue;
        }
        if (preg_match('/^送信元:\s*(.+)$/', $line, $matches)) {
            $settings['from'] = $matches[1];
            continue;
        }
        if (preg_match('/^送信元名:\s*(.+)$/', $line, $matches)) {
            $settings['from_name'] = $matches[1];
            continue;
        }
        if (preg_match('/^件名:\s*(.+)$/', $line, $matches)) {
            $settings['subject'] = $matches[1];
            continue;
        }
        
        // Empty line marks end of settings
        if (trim($line) === '') {
            $inBody = true;
            continue;
        }
        
        // After settings, everything is body content
        if ($inBody) {
            $bodyLines[] = $line;
        }
    }
    
    $settings['body'] = implode("\n", $bodyLines);
    
    return $settings;
}

/**
 * Process email template - replaces placeholders with form data
 * 
 * @param string $templateFile Template filename (without extension)
 * @param array $data Form data associative array
 * @return array Processed settings and body
 */
function process_email_template($templateFile, $data) {
    $settings = parse_email_template($templateFile);
    
    if (!$settings) {
        return false;
    }
    
    // Replace placeholders in body
    $body = $settings['body'];
    foreach ($data as $key => $value) {
        $body = str_replace('[' . $key . ']', $value, $body);
        // Also replace in settings (for dynamic 'to' email)
        if (isset($settings[$key])) {
            $settings[$key] = str_replace('[' . $key . ']', $value, $settings[$key]);
        }
    }
    
    // Also process settings with placeholders
    if (isset($settings['to'])) {
        foreach ($data as $key => $value) {
            $settings['to'] = str_replace('[' . $key . ']', $value, $settings['to']);
        }
    }
    
    // Replace [datetime] with current date/time
    $body = str_replace('[datetime]', date('Y-m-d H:i:s'), $body);
    
    $settings['body'] = $body;
    
    return $settings;
}

/**
 * Send email using template
 * 
 * @param string $templateFile Template filename (without extension)
 * @param array $data Form data
 * @return bool Success status
 */
function send_template_email($templateFile, $data) {
    $template = process_email_template($templateFile, $data);
    
    if (!$template) {
        return false;
    }
    
    $mail = new PHPMailer();
    $mail->isSMTP();
    $mail->Host = SMTP_HOST;
    $mail->SMTPAuth = true;
    $mail->Username = SMTP_USER;
    $mail->Password = SMTP_PASS;
    $mail->Port = SMTP_PORT;
    
    // Use SSL for port 465, TLS for other ports
    if (SMTP_PORT == 465) {
        $mail->SMTPSecure = 'ssl';
    } else {
        $mail->SMTPSecure = 'tls';
    }
    
    $mail->CharSet = 'UTF-8';
    
    // Set from
    $fromName = isset($template['from_name']) ? $template['from_name'] : 'Contact Form';
    $mail->setFrom($template['from'], $fromName);
    
    // Set recipients (comma separated)
    if (isset($template['to'])) {
        $recipients = explode(',', $template['to']);
        foreach ($recipients as $email) {
            $mail->addAddress(trim($email));
        }
    }
    
    // Set subject
    $mail->Subject = $template['subject'];
    
    // Set body
    $mail->Body = $template['body'];
    
    return $mail->send();
}


