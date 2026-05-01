<?php
header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $subject = trim($_POST['subject'] ?? '');
    $message = trim($_POST['message'] ?? '');

    $errors = [];

    if (empty($name)) {
        $errors[] = 'Name is required';
    } elseif (strlen($name) < 2) {
        $errors[] = 'Name must be at least 2 characters';
    }

    if (empty($email)) {
        $errors[] = 'Email is required';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Invalid email format';
    }

    if (empty($subject)) {
        $errors[] = 'Subject is required';
    }

    if (empty($message)) {
        $errors[] = 'Message is required';
    } elseif (strlen($message) < 10) {
        $errors[] = 'Message must be at least 10 characters';
    }

    if (!empty($phone) && !preg_match('/^[0-9+\-\s()]{7,15}$/', $phone)) {
        $errors[] = 'Invalid phone number format';
    }

    if (!empty($errors)) {
        echo json_encode([
            'status' => 'error',
            'message' => implode(', ', $errors)
        ]);
        exit;
    }

    $to = 'irumvahirwamoses001@gmail.com';
    $emailSubject = 'Portfolio Contact: ' . htmlspecialchars($subject);

    $headers = "From: " . $name . " <" . $email . ">\r\n";
    $headers .= "Reply-To: " . $email . "\r\n";
    $headers .= "X-Mailer: PHP/" . phpversion() . "\r\n";
    $headers .= "MIME-Version: 1.0\r\n";
    $headers .= "Content-Type: text/html; charset=UTF-8\r\n";

    $body = "
    <!DOCTYPE html>
    <html>
    <head>
        <style>
            body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; margin: 0; padding: 0; background: #f4f4f4; }
            .container { max-width: 600px; margin: 30px auto; background: #ffffff; border-radius: 10px; overflow: hidden; box-shadow: 0 2px 20px rgba(0,0,0,0.1); }
            .header { background: linear-gradient(135deg, #00d4ff, #7b2ff7); padding: 30px; text-align: center; color: #ffffff; }
            .header h1 { margin: 0; font-size: 24px; }
            .content { padding: 30px; }
            .info-row { display: flex; margin-bottom: 15px; padding: 10px; background: #f9f9f9; border-radius: 5px; }
            .info-label { font-weight: bold; color: #333; min-width: 100px; }
            .info-value { color: #666; }
            .message-box { background: #f9f9f9; padding: 20px; border-radius: 5px; border-left: 4px solid #00d4ff; }
            .message-label { font-weight: bold; color: #333; margin-bottom: 10px; }
            .message-text { color: #666; line-height: 1.6; }
            .footer { text-align: center; padding: 20px; color: #999; font-size: 12px; border-top: 1px solid #eee; }
        </style>
    </head>
    <body>
        <div class='container'>
            <div class='header'>
                <h1>New Contact Message</h1>
                <p>From your portfolio website</p>
            </div>
            <div class='content'>
                <div class='info-row'>
                    <span class='info-label'>Name:</span>
                    <span class='info-value'>" . htmlspecialchars($name) . "</span>
                </div>
                <div class='info-row'>
                    <span class='info-label'>Email:</span>
                    <span class='info-value'><a href='mailto:" . htmlspecialchars($email) . "'>" . htmlspecialchars($email) . "</a></span>
                </div>";

    if (!empty($phone)) {
        $body .= "
                <div class='info-row'>
                    <span class='info-label'>Phone:</span>
                    <span class='info-value'>" . htmlspecialchars($phone) . "</span>
                </div>";
    }

    $body .= "
                <div class='info-row'>
                    <span class='info-label'>Subject:</span>
                    <span class='info-value'>" . htmlspecialchars($subject) . "</span>
                </div>
                <div class='message-box'>
                    <div class='message-label'>Message:</div>
                    <div class='message-text'>" . nl2br(htmlspecialchars($message)) . "</div>
                </div>
            </div>
            <div class='footer'>
                <p>This email was sent from the portfolio contact form.</p>
            </div>
        </div>
    </body>
    </html>";

    if (@mail($to, $emailSubject, $body, $headers)) {
        echo json_encode([
            'status' => 'success',
            'message' => 'Thank you! Your message has been sent successfully. I will get back to you soon.'
        ]);
    } else {
        echo json_encode([
            'status' => 'error',
            'message' => 'Failed to send message. Please try again later or contact me directly at irumvahirwamoses001@gmail.com'
        ]);
    }
} else {
    echo json_encode([
        'status' => 'error',
        'message' => 'Invalid request method.'
    ]);
}
?>
