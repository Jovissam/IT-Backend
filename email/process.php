<pre>
<?php

include "PHPMailer/src/PHPMailer.php";
include "PHPMailer/src/SMTP.php";
// include "PHPMailer/src/Exception.php";

print_r($_FILES);
function sendemail ($to, $subject, $body, $attach){
    $host = "smtp-jovis.alwaysdata.net";
    $username = "jovis@alwaysdata.net";
    $password = "nwachukwu";
    $port = "465";
    
    $mail = new PHPMailer(true);
try {
    //Server settings
    $mail->SMTPDebug = SMTP::DEBUG_OFF;                      //Enable verbose debug output
    $mail->isSMTP();                                            //Send using SMTP
    $mail->Host       = $host;                     //Set the SMTP server to send through
    $mail->SMTPAuth   = true;                                   //Enable SMTP authentication
    $mail->Username   = $username;                     //SMTP username
    $mail->Password   = $password;                               //SMTP password
    $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;            //Enable implicit TLS encryption
    $mail->Port       = $port;                                    //TCP port to connect to; use 587 if you have set SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS

    //Recipients
    $mail->setFrom($username, 'cravelab');
    $mail->addAddress($to, 'Joe User');     //Add a recipient
    // $mail->addAddress('ellen@example.com');               //Name is optional
    // $mail->addReplyTo('info@example.com', 'Information');
    // $mail->addCC('cc@example.com');
    // $mail->addBCC('bcc@example.com');

    //Attachments
    $mail->addAttachment($attach);         //Add attachments
    // $mail->addAttachment('/tmp/image.jpg', 'new.jpg');    //Optional name

    //Content
    $mail->isHTML(true);                                  //Set email format to HTML
    $mail->Subject = $subject;
    $mail->Body    = $body;
    $mail->AltBody = strip_tags($body);

    $mail->send();
    echo 'Message has been sent';
} catch (Exception $e) {
    echo "Message could not be sent. Mailer Error: {$mail->ErrorInfo}";
    // return header("location:index.php");
}
}

$recipientEmail = $_POST["recipientEmail"];
$subject = $_POST["subject"];
$content = $_POST["content"];
$file = $_FILES["files"];

// rename file
$ext = explode("/", $file["type"]);
$stamp = time();
$location = "uploads/$stamp.$ext[1]";
if (move_uploaded_file($file["tmp_name"], $location)) {
   
    sendemail($recipientEmail, $subject, $content, $location);
}



