<?php
session_start();

// Check if PHPMailer is loaded
echo '<h2>PHPMailer Check</h2>';

if (class_exists('PHPMailer\PHPMailer\PHPMailer')) {
    echo '<p style="color:green;">✓ PHPMailer is loaded</p>';
} else {
    echo '<p style="color:red;">✗ PHPMailer NOT loaded</p>';
}

// Check where it's loaded from
echo '<h3>PHPMailer Location:</h3>';
echo '<pre style="background:#f4f4f4;padding:10px;">';
echo 'PHPMailer class exists: ' . (class_exists('PHPMailer\PHPMailer\PHPMailer') ? 'Yes' : 'No') . "\n";
echo 'Location: ' . (new ReflectionClass('PHPMailer\PHPMailer\PHPMailer'))->getFileName() . "\n";
echo '</pre>';

// Also check MailService
echo '<h3>MailService Location:</h3>';
echo '<pre style="background:#f4f4f4;padding:10px;">';
echo 'MailService class exists: ' . (class_exists('App\Services\MailService') ? 'Yes' : 'No') . "\n";
if (class_exists('App\Services\MailService')) {
    echo 'Location: ' . (new ReflectionClass('App\Services\MailService'))->getFileName() . "\n";
}
echo '</pre>';

require_once __DIR__ . '/app/Services/MailService.php';

// ... rest of your test code