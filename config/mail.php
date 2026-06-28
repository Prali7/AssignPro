<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require __DIR__ . '/PHPMailer/Exception.php';
require __DIR__ . '/PHPMailer/PHPMailer.php';
require __DIR__ . '/PHPMailer/SMTP.php';
function sendCredentialsEmail($toEmail, $toName, $plainPassword, $role) {
    $mail = new PHPMailer(true);
    try {
        $mail->isSMTP();
        $mail->Host       = 'smtp.gmail.com';
        $mail->SMTPAuth   = true;
        $mail->Username   = 'pralishagiri98@gmail.com'; 
        $mail->Password   = 'lfpmspfrarbksorx';           
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port       = 587;

        $mail->setFrom('your_gmail_username@gmail.com', 'Assignment Manager Server');
        $mail->addAddress($toEmail, $toName);

        $mail->isHTML(true);
        $mail->Subject = 'Your Account Details - Assignment Manager';
        
        $loginUrl = "http://" . $_SERVER['HTTP_HOST'] . "/assignment_manager/login.php";

        $mail->Body = "
            <div style='font-family: Arial, sans-serif; padding: 20px; color: #333;'>
                <h2 style='color: #008080;'>Welcome to Assignment Manager</h2>
                <p>Hello <strong>$toName</strong>,</p>
                <p>Your access account has been created successfully as a <strong>" . ucfirst($role) . "</strong>.</p>
                <div style='background-color: #f7fafc; padding: 15px; border-left: 4px solid #008080; margin: 15px 0;'>
                    <p style='margin: 4px 0;'><strong>System Access Link:</strong> <a href='$loginUrl'>$loginUrl</a></p>
                    <p style='margin: 4px 0;'><strong>Username Email:</strong> $toEmail</p>
                    <p style='margin: 4px 0;'><strong>Temporary Password:</strong> $plainPassword</p>
                </div>
                <p style='color: #dd6b20;'><em>Please make sure to change your temporary password immediately upon your first login.</em></p>
            </div>
        ";

        $mail->send();
        return true;
    } catch (Exception $e) {
        return false;
    }
}