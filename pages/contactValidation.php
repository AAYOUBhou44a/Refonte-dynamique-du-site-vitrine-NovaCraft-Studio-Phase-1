
<?php
//Import PHPMailer classes into the global namespace
//These must be at the top of your script, not inside a function
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;

//Load Composer's autoloader (created by composer, not included with PHPMailer)
require 'vendor/autoload.php';


$contactsFile = 'contacts.json';
$erreurs = [];

if($_SERVER['REQUEST_METHOD'] == 'POST'){
  $nom = trim($_POST['nom']);
  if(empty($nom)){
    $erreurs['erreurNom'] = 'il faut entrer un nom';
  }
  $email = trim($_POST['email']);
  if(!filter_var($email, FILTER_VALIDATE_EMAIL)){
    $erreurs['erreurEmail'] = 'Email invalid';
  }
  $message = trim($_POST['message']);
  if(empty($message)){
    $erreurs['erreurMessage'] = 'il faut entrer un message';
  }

  // htmlspecialchars($nom); 
  
if(count($erreurs) === 0){






//Create an instance; passing `true` enables exceptions
$mail = new PHPMailer(true);

try {
    //Server settings
    
    // $mail->SMTPDebug = SMTP::DEBUG_SERVER;                      //Enable verbose debug output
    $mail->isSMTP();                                            //Send using SMTP
    $mail->Host       = 'smtp.gmail.com';                     //Set the SMTP server to send through
    $mail->SMTPAuth   = true;                                   //Enable SMTP authentication
    $mail->Username   = 'houddaayoub34@gmail.com';                     //SMTP username
    $mail->Password   = 'femg xcrs tjgv lzkv';                               //SMTP password
    $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;            //Enable implicit TLS encryption
    $mail->Port       = 587;                                    //TCP port to connect to; use 587 if you have set `SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS`

    //Recipients
    $mail->setFrom('houddaayoub34@gmail.com', 'AUB');
    $mail->addAddress($email, 'recipient');     //Add a recipient
    // $mail->addAddress('ellen@example.com');               //Name is optional
    $mail->addReplyTo('houddaayoub34@gmail.com', 'AUB');
    // $mail->addCC('cc@example.com');
    // $mail->addBCC('bcc@example.com');

    //Attachments
    $mail->addAttachment('assets/emailimg.jpg', 'image envoyé au lociteur');         //Add attachments
    // $mail->addAttachment('/tmp/image.jpg', 'new.jpg');    //Optional name

    //Content
    $mail->isHTML(true);                                  //Set email format to HTML
    $mail->Subject = 'PHPMailer Practice';
    $mail->Body    = 
    'Ton contact est ajouté avec succès'. '<br>' .
    '<i>Nom :        </i>' . htmlspecialchars($nom). '<br>' .
    '<i>Email :      </i>' . htmlspecialchars($email) . '<br>' .
    '<i>Message :    </i> : ' . htmlspecialchars($message) . '<br>'
    ;
    // $mail->AltBody = 'This is the body in plain text for non-HTML mail clients';

    $mail->send();
} catch (Exception $e) {
    echo "Message could not be sent. Mailer Error: {$mail->ErrorInfo}";
}







  $done = 'Contact ajouté avec succès';

  $contacts = file_exists($contactsFile) ? json_decode(file_get_contents($contactsFile)) : [];


  $contacts[] = [
    'nom' => $nom,
    'email' => $email,
    'message' => $message
  ];

   file_put_contents($contactsFile, json_encode($contacts, JSON_PRETTY_PRINT));
}
}