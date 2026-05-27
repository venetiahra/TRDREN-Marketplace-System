<?php
session_start();

require_once __DIR__ . '/app/Services/MailService.php';

$to = $_GET['to'] ?? 'trxmcln@gmail.com';

$mailer = new MailService();

$subject = 'TRDREN Mail Test';
$html = '
    <div style="font-family: Arial, sans-serif; padding: 20px; border-radius: 16px; background: #f8fafc;">
        <h2 style="color:#ec4899;">TRDREN Mail Test</h2>
        <p>If you received this email, PHPMailer is working.</p>
        <p><strong>Sent at:</strong> ' . date('Y-m-d H:i:s') . '</p>
    </div>
';

$result = $mailer->send($to, $subject, $html);

echo '<h2>TRDREN Email Test Result</h2>';

if ($result) {
    echo '<p style="color:green;font-weight:bold;">Email test completed.</p>';
    echo '<p>Check your inbox or check local mail logs if mail is disabled.</p>';
} else {
    echo '<p style="color:red;font-weight:bold;">Email test failed.</p>';
    echo '<p>Check SMTP config or PHPMailer installation.</p>';
}

echo '<hr>';
echo '<p><strong>Recipient:</strong> ' . htmlspecialchars($to) . '</p>';
echo '<p><strong>Mail config file:</strong> app/Config/mail.php</p>';
echo '<p><strong>If enabled=false:</strong> check storage/mail_logs</p>';
?>