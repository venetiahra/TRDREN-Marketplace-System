<?php
echo '<h2>Check PHPMailer Locations</h2>';

$paths = [
    '__DIR__ . /vendor/autoload.php' => __DIR__ . '/../vendor/autoload.php',
    'public/vendor/phpmailer/src/PHPMailer.php' => __DIR__ . '/../public/vendor/phpmailer/src/PHPMailer.php',
    'vendor/phpmailer/src/PHPMailer.php' => __DIR__ . '/../vendor/phpmailer/src/PHPMailer.php',
];

foreach ($paths as $name => $path) {
    echo '<p><strong>' . $name . '</strong></p>';
    echo '<p>Path: ' . $path . '</p>';
    echo '<p>Exists: ' . (file_exists($path) ? '✓ YES' : '✗ NO') . '</p>';
    echo '<hr>';
}
?>