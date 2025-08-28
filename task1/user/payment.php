<?php

require __DIR__ . '/../libs/PHPMailer/src/PHPMailer.php';
require __DIR__ . '/../libs/PHPMailer/src/Exception.php';

use PHPMailer\PHPMailer\PHPMailer;

require __DIR__ . '/user.php';
require __DIR__ . '/../vendor/autoload.php';

$totalAmount = 0;
$discountThreshold = 200000;
$discountPercentage = $_SESSION['discount'] ?? '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach ($_POST as $key => $value) {
        if (strpos($key, 'sum_') === 0) {
            $totalAmount += (float) $value; 
        }
    }
}

if ($totalAmount > $discountThreshold) {
    $totalAmount -= ($discountPercentage * $totalAmount) / 100;
}



if (isset($_POST['pay'])) {


    $mail = new PHPMailer(true);

    $mail->isSMTP();
    // $mail->SMTPDebug = 2; 
    $mail->Host = 'smtp.gmail.com';
    $mail->SMTPAuth = true;
    $mail->Username = 'davtyandavit761@gmail.com';
    $mail->Password = 'hustkmotwrjmjmrz';
    $mail->SMTPSecure = 'ssl'; 
    $mail->Port = 465;

    $email = $_POST['email'];

    $mail->setFrom('davtyandavit761@gmail.com', 'Davit Davtyan');
    $mail->addAddress($email, 'Հարգելի ուսանող');
    $mail->isHTML(true);
    $mail->Subject = 'Payment';
    $mail->Body = 'Հարգելի ուսանող, դուք պետք է վճարեք ՝ '.$totalAmount.'դր:';

    try {
        $mail->send();
        echo '<script type="text/javascript">
                alert("Հարգելի ուսանող, նամակը ուղարկված է։");
                window.location.href = "./user.php";
              </script>';
    } catch (Exception $e) {
        echo "Message could not be sent. Mailer Error: {$mail->ErrorInfo}";
    }
}