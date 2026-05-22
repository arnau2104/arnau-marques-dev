<?php 
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;
if(isset($_POST['name']) && isset($_POST['email']) && isset($_POST['message'])) {

    $name = htmlspecialchars($_POST['name']);
    $email = htmlspecialchars($_POST['email']);
    $message = htmlspecialchars($_POST['message']);

   //Import PHPMailer classes into the global namespace
    //These must be at the top of your script, not inside a function


    /*
    
    Email type 1: email enviat desd ela pagina de contacte
    Email type 2: email de confirmacio de compra/reserva
    
    */
        //import the phpmailer files
    require __DIR__ . '/PHPMailer/Exception.php';
    require __DIR__ . '/PHPMailer/PHPMailer.php';
    require __DIR__ . '/PHPMailer/SMTP.php';



       //Create an instance; passing `true` enables exceptions
    $mail = new PHPMailer(true);

    try {
        //Server settings
        $mail->SMTPDebug = 0;                      //Enable verbose debug output  //0 debug desactivado 2 activado
        $mail->isSMTP();                                            //Send using SMTP
        $mail->Host       = 'smtp.hostinger.com';                     //Direccion del servidor SMTP
        $mail->SMTPAuth   = true;                                   //Enable SMTP authentication, Necesario para poder enviar correos a gmail, ya que la requierien
        $mail->Username   = 'info@arnaumarques.dev';                     //SMTP username
        $mail->Password   = 'Penyaorient21#';                               //SMTP password
        $mail->SMTPSecure =  PHPMailer::ENCRYPTION_STARTTLS;                                  //Verificar si dominio te protocolo ssl sino poner tls           
        $mail->Port       = 587;                                    //TCP port to connect to; use 587 if you have set `SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS`

       
        
        $recipient = 'info@arnaumarques.dev';

        //Recipients
        $mail->setFrom('info@arnaumarques.dev', "Arnau Marques");
        $mail->addAddress($recipient);     //Add a recipient
    
        
            $mail->addReplyTo($email, $name);
        

            $emailBody = "
                <!DOCTYPE html>
                    <html lang=\"es\">
                    <head>
                    <meta charset=\"UTF-8\">
                    <title>Mensaje de contacto</title>
                    <style>
                        body {
                        font-family: Arial, sans-serif;
                        background-color: #f9f9f9;
                        color: #333333;
                        padding: 20px;
                        }
                        .container {
                        background-color: #ffffff;
                        border: 1px solid #dddddd;
                        border-radius: 8px;
                        max-width: 600px;
                        margin: 0 auto;
                        padding: 20px;
                        }
                        h2 {
                        color: #007bff;
                        margin-top: 0;
                        }
                        .info {
                        margin-bottom: 15px;
                        }
                        .label {
                        font-weight: bold;
                        }
                        .mensaje {
                        white-space: pre-line;
                        margin-top: 10px;
                        }
                        .footer {
                        font-size: 12px;
                        color: #999999;
                        margin-top: 30px;
                        text-align: center;
                        }
                    </style>
                    </head>
                    <body>
                    <div class=\"container\">
                        <h2>Mensaje desde el formulario de contacto</h2>

                        <div class=\"info\">
                        <span class=\"label\">Nombre:</span> $name
                        </div>
                        <div class=\"info\">
                        <span class=\"label\">Correo electrònico:</span> $email
                        </div>
                        
                        <div class=\"info mensaje\">
                        <span class=\"label\">Mensaje:</span><br>
                        $message
                        </div>

                        <div class=\"footer\">
                        Este correo ha sido generado desde arnaumarques.dev
                        </div>
                    </div>
                    </body>
                    </html>
                    ";
            

        //Content
        $mail->isHTML(true);                                  //Set email format to HTML
        $mail->CharSet = 'UTF-8';
        $mail->Subject = "Formulari contacto web - $name"; //asunto de email
        $mail->Body    = $emailBody; //contenido del correo
        


        $mail->send();
        
      echo '1';
        } catch (Exception $e) {
         
      echo 'Error: ' . $e->getMessage();
    }
}else {
   echo '0';
}

?>