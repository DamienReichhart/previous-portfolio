<?php

namespace App\Controller;

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

class ContactController extends Controller
{
    final public function index() : void
    {

        $errors = [];
        if (isset($_POST['name'])){
            $errors = $this->validate([
                'name' => 'required|string|min:3',
                'email' => 'required|email',
                'message' => 'required|string|min:10',
            ],$errors);

            $name = $_POST['name'];
            $email = $_POST['email'];
            $message = $_POST['message'];

            if (empty($errors)){
                $selfMessage = <<<EOF
                <h1>Nouveau message de $name</h1>
                <h2>Email : $email </h2>
                <p>$message</p>
                EOF;

                $thanks_message = <<<EOF
                <h1>Merci pour votre message</h1>
                <p>J'ai bien reçu votre message et je vous répondrais dans les plus brefs délais.</p>
                <p>En attendant, n'hésitez pas à consulter mon site web pour en savoir plus sur mes services.</p>
                <p>À bientôt !</p>
                <p>Damien Reichhart</p>
                EOF;

                $this->sendMail("Nouveau message de " . $name, $selfMessage, $_ENV['ADMIN_EMAIL']);

                $this->sendMail("Merci pour votre inscription", $thanks_message, $email);

                $this->redirect('/blog');
            }
        }

        $this->display('contact/index.twig', [
            'errors'=>$errors,
        ]);
    }


    protected function sendMail(string $subject, string $body, string $recipient) : bool
    {

        if ($_SERVER['REQUEST_URI'] != '/contact'){
            $this->webError(404);
        }
        $mail = new PHPMailer(true); //Argument true in constructor enables exceptions

        $mail->isSMTP();
        $mail->SMTPDebug = false;
        $mail->Host = $_ENV['SMTP_HOST'];
        $mail->Port = 587;
        $mail->SMTPAuth = true;
        $mail->Username = $_ENV['SMTP_USERNAME']; // h8d%1YXn6w^h96Ai
        $mail->Password = $_ENV['SMTP_PASSWORD'];


        $mail->From = $_ENV['SMTP_FROM'];
        $mail->FromName = $_ENV['SMTP_FROM_NAME'];

        // Set the recipient address
        $mail->addAddress($recipient, );


        $mail->isHTML(true);

        $mail->Subject = $subject;
        $mail->Body = $body;

        try {
            $mail->send();
        } catch (Exception $e) {
            return false;
        }

        return True;
    }
}