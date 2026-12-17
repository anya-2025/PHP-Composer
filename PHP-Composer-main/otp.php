<!-- Steps to sending mail using composer -->

 <!-- step1: Install composer
 step2: (On CMD)type composer (if runs)
 step3: Install php mailer 
 run this command: composer require phpmailer/phpmailer
 step4: create mailfile.php(Copy the below mail code)
 step5: create folder and in path section type cmd and run this command: composer require phpmailer/phpmailer -->

<?php

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'vendor/autoload.php';

$mail = new PHPMailer(true);

try {
    // $mail->SMTPDebug = 2;                                       
    $mail->isSMTP();                                            
    $mail->Host       = 'smtp.gfg.com';                    
    $mail->SMTPAuth   = true;                             
    $mail->Username   = 'h@example.com';                 
    $mail->Password   = 'YOUR_PASSWORD';                        
    $mail->SMTPSecure = 'tls';                       
    $mail->Port       = 587;  

    $mail->setFrom('h@example.com', 'Name');           
    // $mail->addAddress('');
    $mail->addAddress('y@example.com', 'Name');
     
    $mail->isHTML(true);                                  
    $mail->Subject = 'Subject';
    $mail->Body    = '<h2>Good morning pineapple</h2>';
    $mail->AltBody = 'Body in plain text for non-HTML mail clients';
    $mail->send();
    echo "Mail has been sent successfully!";
} catch (Exception $e) {
    echo "Message could not be sent. Mailer Error: {$mail->ErrorInfo}";
}

?>