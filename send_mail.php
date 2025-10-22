<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require __DIR__ . '/vendor/autoload.php'; // PHPMailer installed via Composer

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $adminName = htmlspecialchars($_POST['username']);
    $recipientEmail = htmlspecialchars($_POST['email']);
    $recipientName = htmlspecialchars($_POST['recipient_name']);

    // Ensure recipient name is provided
    if (empty($recipientName)) {
        echo "Error: Recipient name is required.";
        exit;
    }

    // Admin WhatsApp number (in international format without +)
    $adminWhatsApp = '254758361830'; // <-- Replace with your WhatsApp number

    // URL-encoded WhatsApp messages
    $yesMessage = urlencode("Hello, I am $recipientName. I am interested in joining ShadowTech Pro.");
    $noMessage  = urlencode("Hello, I am $recipientName. I am NOT interested in joining ShadowTech Pro.");

    // Email body with 6 core courses and WhatsApp buttons
    $messageBody = "
    <div style='font-family:Segoe UI, sans-serif; background:#f4f7ff; padding:20px; border-radius:10px;'>
      <h2 style='color:#0078ff;'>Congratulations, $recipientName!</h2>
      <p>Welcome to <b>ShadowTech Pro</b> — the smart world for computer experts with modern skills in technology, creativity, and innovation.</p>
      <p>We’re thrilled to have you join our vibrant community of learners and professionals.</p>
      
      <p style='font-weight:bold; margin-top:20px;'>Here are 6 of our main marketable courses:</p>
      <ul style='background:#e7f0ff; padding:15px; border-radius:8px; list-style-type:circle; line-height:1.8;'>
        <li>Web Development (HTML, CSS, JavaScript, PHP)</li>
        <li>Mobile App Development (Android & iOS)</li>
        <li>Data Science & Analytics (Python, SQL, AI)</li>
        <li>Cybersecurity & Ethical Hacking</li>
        <li>UI/UX Design & Digital Product Design</li>
        <li>Cloud Computing & DevOps (AWS, Azure, Docker)</li>
      </ul>

      <p style='margin-top:20px;'>Warm regards,<br><b>$adminName</b></p>
      <hr style='border:none; border-top:1px solid #ccc; margin:20px 0;'/>
      <p>Are you interested in joining us?</p>
      <p>
        <a href='https://wa.me/$adminWhatsApp?text=$yesMessage' target='_blank' style='background:#28a745; color:#fff; padding:10px 15px; text-decoration:none; border-radius:8px;'>Yes</a>
        <a href='https://wa.me/$adminWhatsApp?text=$noMessage' target='_blank' style='background:#dc3545; color:#fff; padding:10px 15px; text-decoration:none; border-radius:8px;'>Not</a>
      </p>
    </div>";

    $mail = new PHPMailer(true);
    try {
        $mail->isSMTP();
        $mail->Host = 'smtp.gmail.com'; 
        $mail->SMTPAuth = true;
        $mail->Username = 'shadowkenya254@gmail.com'; // Your Gmail
        $mail->Password = 'kkqzjihxpddrcunp'; // App Password
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port = 587;

        $mail->setFrom('shadowkenya254@gmail.com', 'ShadowTech Pro');
        $mail->addAddress($recipientEmail);
        $mail->isHTML(true);
        $mail->Subject = "Welcome to ShadowTech Pro, $recipientName!";
        $mail->Body = $messageBody;

        $mail->send();
        echo "Email sent successfully to $recipientName ($recipientEmail)!";
    } catch (Exception $e) {
        echo "Error sending email: {$mail->ErrorInfo}";
    }
}
?>
