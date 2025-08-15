<?php
ini_set( 'display_errors', 1 );
error_reporting( E_ALL );
require("class.phpmailer.php");
require("class.smtp.php");


if(empty($_POST['name']) || empty($_POST['subject']) || empty($_POST['message']) || !filter_var($_POST['email'], FILTER_VALIDATE_EMAIL)) {
  http_response_code(500);
  exit();
}

$name = strip_tags(htmlspecialchars($_POST['name']));
$email = strip_tags(htmlspecialchars($_POST['email']));
$m_subject = strip_tags(htmlspecialchars($_POST['subject']));
$message = strip_tags(htmlspecialchars($_POST['message']));

// Datos de la cuenta de correo utilizada para enviar vía SMTP
$smtpHost = "c1532018.ferozo.com";  // Dominio alternativo brindado en el email de alta
$smtpUsuario = "soporte@instalacioneselectricasdelnoroeste.com";  // Mi cuenta de correo
$smtpClave = "Instalacioneselectricas1";  // Mi contraseña

$mail = new PHPMailer();
$mail->SMTPDebug = 2;  
$mail->IsSMTP();
$mail->SMTPAuth = true;
$mail->Port = 465;
$mail->SMTPSecure = 'ssl';
$mail->IsHTML(true); 
$mail->CharSet = "utf-8";

// VALORES A MODIFICAR //
$mail->Host = $smtpHost;
$mail->Username = $smtpUsuario;
$mail->Password = $smtpClave;

$to = "soporte@instalacioneselectricasdelnoroeste.com"; // Change this email to your //

$mail->From = $email; // Email desde donde envío el correo.
$mail->FromName = $name;
$mail->AddAddress($to); // Esta es la dirección a donde enviamos los datos del formulario

$mail->Subject = "Formulario desde el Sitio Web"; // Este es el titulo del email.
$mensajeHtml = nl2br($message);
$mail->Body = "
<html>

<body>

<h1>Recibiste un nuevo mensaje desde el formulario de contacto</h1>

<p>Informacion enviada por el usuario de la web:</p>

<p>nombre: {$name}</p>

<p>email: {$email}</p>


<p>asunto: {$m_subject}</p>

<p>mensaje: {$message}</p>

</body>

</html>

<br />"; // Texto del email en formato HTML
$mail->AltBody = "{$message} \n\n "; // Texto sin formato HTML
// FIN - VALORES A MODIFICAR //

$mail->SMTPOptions = array(
  'ssl' => array(
      'verify_peer' => false,
      'verify_peer_name' => false,
      'allow_self_signed' => true
  )
);

$estadoEnvio = $mail->Send();
if($estadoEnvio){
  http_response_code(500);
} else {
  http_response_code(500);
}

?>