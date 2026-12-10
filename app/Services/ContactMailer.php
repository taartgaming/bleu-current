<?php

namespace App\Services;

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;


//require 'settings.php';
//require 'vendor/autoload.php';

class ContactMailer
{
    public function send($contact)
    {
        $mail = new PHPMailer(true);


        try {
//            $mail->isSMTP();
//            $mail->Host = 'smtp.gmail.com';
//            $mail->SMTPAuth = true;
//            $mail->Username = 'davenagesser12@gmail.com';
//            $mail->Password = 'goqf uitz ayoc qwqa';
//            $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
//            $mail->Port = 587;

            $mail->isSMTP();
            $mail->Host = 'smtp.gmail.com';
            $mail->SMTPAuth = true;

            $mail->Username = 'bluecurrentorg@gmail.com';
            $mail->Password = 'yuiunqojawpbshwe';

            $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
            $mail->Port = 587;

            $mail->setFrom('bluecurrentorg@gmail.com', 'Blue Current');
            $mail->addAddress($contact->email, $contact->name);


//            $mail->setFrom('davenagesser12@gmail.com', 'Nieuwe vraag');
//            $mail->addAddress('cle2mail123@gmail.com');


            $mail->isHTML(true);
            $mail->CharSet = 'UTF-8';
            $mail->Encoding = 'base64';
            $mail->Subject = 'Confirmation of your contact message';
            $mail->Body = view('mail.contact-message', [
                'name' => $contact->name,
                'email' => $contact->email,
                'subject' => $contact->subject,
                'contactMessage' => $contact->message,
            ])->render();

            $mail->send();

        } catch (Exception $e) {
            echo "Fout: {$mail->ErrorInfo}";
        }
    }
}



