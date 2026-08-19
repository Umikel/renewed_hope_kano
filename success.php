<?php
session_start();

if (!isset($_SESSION['message']) || $_SESSION['message_type'] !== 'success-msg') {
    header('Location: form.php');
    exit;
}

$message = $_SESSION['message'];
unset($_SESSION['message']);
unset($_SESSION['message_type']);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registration Successful | RHA Kano State</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:opsz,wght@14..32,300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { background: #f0f9f0; font-family: 'Inter', sans-serif; min-height: 100vh; display: flex; align-items: center; justify-content: center; padding: 24px; }
        .success-container { max-width: 550px; width: 100%; background: white; border-radius: 36px; box-shadow: 0 20px 35px -12px rgba(0, 40, 0, 0.15); text-align: center; padding: 48px 32px; }
        .success-icon { width: 80px; height: 80px; background: #2e7d32; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 24px; }
        .success-icon i { font-size: 48px; color: white; }
        h1 { color: #1e4a1e; margin-bottom: 16px; font-size: 28px; }
        .message-content { background: #e8f3e8; padding: 20px; border-radius: 20px; margin: 20px 0; text-align: left; line-height: 1.8; color: #1e5a1e; }
        .btn { display: inline-block; background: linear-gradient(105deg, #1f6e1f, #2a8e2a); color: white; text-decoration: none; padding: 14px 32px; border-radius: 48px; font-weight: 600; transition: all 0.25s; margin: 10px 5px; }
        .btn:hover { transform: scale(1.02); background: linear-gradient(105deg, #155c15, #1f731f); }
        .btn-secondary { background: linear-gradient(105deg, #4a674a, #5a7a5a); }
        .reference-note { margin-top: 24px; font-size: 12px; color: #8aa88a; }
        @media print {
            body { background: white; padding: 0; }
            .btn { display: none; }
            .success-container { box-shadow: none; }
        }
    </style>
</head>
<body>
    <div class="success-container">
        <div class="success-icon">
            <i class="fas fa-check-circle"></i>
        </div>
        <h1>Registration Successful!</h1>
        <div class="message-content">
            <?php echo $message; ?>
        </div>
        <p>Your information has been securely stored in our database.</p>
        <a href="index.php" class="btn"><i class="fas fa-home"></i> Register Another Person</a>
        <a href="#" class="btn btn-secondary" onclick="window.print();return false;"><i class="fas fa-print"></i> Print Confirmation</a>
        <div class="reference-note">
            <i class="fas fa-phone-alt"></i> For support, contact your LGA Coordinator<br>
            <i class="fas fa-envelope"></i> Email: support@rha-kano.gov.ng
        </div>
    </div>
</body>
</html>