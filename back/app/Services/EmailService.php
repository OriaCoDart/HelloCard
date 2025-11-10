<?php

/**
 * @file EmailService.php
 * @brief Email sending service using PHPMailer and Brevo SMTP
 * @author Oriane Barreau
 * 
 * @details
 * Professional email service using PHPMailer library with Brevo SMTP.
 * Handles transactional emails with HTML templates and attachments.
 * 
 * Features:
 * - PHPMailer 6.9 for reliable email sending
 * - Brevo SMTP for professional deliverability
 * - Egulias Email Validator for address validation
 * - HTML emails with plain text fallback
 * - Attachment support (invoices, documents)
 * - DKIM/SPF authentication via Brevo
 * - Error logging and exception handling
 * 
 * Brevo Configuration:
 * - SMTP Host: smtp-relay.brevo.com
 * - Port: 587 (STARTTLS)
 * - Authentication: API key from environment
 * 
 * Email addresses:
 * - no-reply@hellocard.ecographiste.fr (automated)
 * - contact@hellocard.ecographiste.fr (support)
 */

require_once __DIR__ . '/../../vendor/autoload.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;
use Egulias\EmailValidator\EmailValidator;
use Egulias\EmailValidator\Validation\RFCValidation;

class EmailService
{
    private $mailer;
    private $validator;
    private $fromEmail = 'no-reply@hellocard.ecographiste.fr';
    private $fromName = 'HelloCard';
    private $replyTo = 'contact@hellocard.ecographiste.fr';

    public function __construct()
    {
        $this->mailer = new PHPMailer(true);
        $this->validator = new EmailValidator();

        try {
            $this->mailer->isSMTP();
            $this->mailer->Host = $_ENV['BREVO_SMTP_HOST'] ?? 'smtp-relay.brevo.com';
            $this->mailer->SMTPAuth = true;
            $this->mailer->Username = $_ENV['BREVO_SMTP_USER'];
            $this->mailer->Password = $_ENV['BREVO_SMTP_PASS'];
            $this->mailer->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
            $this->mailer->Port = $_ENV['BREVO_SMTP_PORT'] ?? 587;
            $this->mailer->CharSet = 'UTF-8';
            $this->mailer->Encoding = 'base64';
            $this->mailer->SMTPDebug = SMTP::DEBUG_OFF;
            $this->mailer->setFrom($this->fromEmail, $this->fromName);
            $this->mailer->addReplyTo($this->replyTo, 'Support HelloCard');
        } catch (Exception $e) {
            error_log("EmailService initialization error: " . $e->getMessage());
            throw new Exception("Failed to initialize email service");
        }
    }

    public function sendWelcomeEmail($recipientEmail, $recipientName, $data = [])
    {
        if (!$this->validateEmail($recipientEmail)) {
            error_log("Invalid email address: $recipientEmail");
            return false;
        }

        try {
            $this->mailer->clearAddresses();
            $this->mailer->clearAttachments();
            $this->mailer->addAddress($recipientEmail, $recipientName);
            $this->mailer->isHTML(true);
            $this->mailer->Subject = 'Bienvenue sur HelloCard !';
            $this->mailer->Body = $this->getWelcomeEmailTemplate($recipientName, $data);
            $this->mailer->AltBody = $this->getWelcomeEmailPlainText($recipientName);

            $result = $this->mailer->send();
            if ($result) {
                error_log("Welcome email sent successfully to: $recipientEmail");
            }
            return $result;
        } catch (Exception $e) {
            error_log("Welcome email error: " . $e->getMessage());
            return false;
        }
    }

    public function sendInvoiceEmail($recipientEmail, $recipientName, $invoicePath, $invoiceData)
    {
        if (!$this->validateEmail($recipientEmail)) {
            error_log("Invalid email address: $recipientEmail");
            return false;
        }

        if (!file_exists($invoicePath)) {
            error_log("Invoice file not found: $invoicePath");
            return false;
        }

        try {
            $this->mailer->clearAddresses();
            $this->mailer->clearAttachments();
            $this->mailer->addAddress($recipientEmail, $recipientName);
            $this->mailer->addAttachment($invoicePath, "facture_{$invoiceData['number']}.pdf", 'base64', 'application/pdf');
            $this->mailer->isHTML(true);
            $this->mailer->Subject = "Votre facture HelloCard n°{$invoiceData['number']}";
            $this->mailer->Body = $this->getInvoiceEmailTemplate($recipientName, $invoiceData);
            $this->mailer->AltBody = $this->getInvoiceEmailPlainText($recipientName, $invoiceData);

            $result = $this->mailer->send();
            if ($result) {
                error_log("Invoice email sent successfully to: $recipientEmail");
            }
            return $result;
        } catch (Exception $e) {
            error_log("Invoice email error: " . $e->getMessage());
            return false;
        }
    }

    public function sendPasswordResetEmail($recipientEmail, $resetToken)
    {
        if (!$this->validateEmail($recipientEmail)) {
            error_log("Invalid email address: $recipientEmail");
            return false;
        }

        try {
            $this->mailer->clearAddresses();
            $this->mailer->clearAttachments();
            $this->mailer->addAddress($recipientEmail);

            $resetLink = "https://hellocard.ecographiste.fr/reset-password?token=$resetToken";

            $this->mailer->isHTML(true);
            $this->mailer->Subject = 'Réinitialisation de votre mot de passe HelloCard';
            $this->mailer->Body = $this->getPasswordResetTemplate($resetLink);
            $this->mailer->AltBody = "Réinitialisez votre mot de passe : $resetLink\n\nCe lien expire dans 1 heure.";

            return $this->mailer->send();
        } catch (Exception $e) {
            error_log("Password reset email error: " . $e->getMessage());
            return false;
        }
    }

    private function validateEmail($email)
    {
        return $this->validator->isValid($email, new RFCValidation());
    }

    private function getWelcomeEmailTemplate($name, $data)
    {
        return "
        <!DOCTYPE html>
        <html>
        <head><meta charset='UTF-8'></head>
        <body style='font-family: Arial, sans-serif; line-height: 1.6; color: #333;'>
            <div style='max-width: 600px; margin: 0 auto; padding: 20px;'>
                <div style='background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); padding: 40px 30px; text-align: center; border-radius: 10px 10px 0 0;'>
                    <h1 style='color: white; margin: 0; font-size: 28px;'>Bienvenue sur HelloCard !</h1>
                </div>
                <div style='background: #ffffff; padding: 40px 30px; border: 1px solid #e0e0e0; border-top: none; border-radius: 0 0 10px 10px;'>
                    <p style='font-size: 16px;'>Bonjour <strong>{$name}</strong>,</p>
                    <p>Nous sommes ravis de vous compter parmi nous ! 🎉</p>
                    <p>Votre compte HelloCard est maintenant actif.</p>
                    <div style='text-align: center; margin: 40px 0;'>
                        <a href='https://hellocard.ecographiste.fr/dashboard' style='background: #667eea; color: white; padding: 16px 40px; text-decoration: none; border-radius: 8px; display: inline-block; font-weight: bold;'>
                            Accéder à mon espace
                        </a>
                    </div>
                    <p style='font-size: 13px; color: #666;'>
                        Besoin d'aide ? <a href='mailto:contact@hellocard.ecographiste.fr' style='color: #667eea;'>contact@hellocard.ecographiste.fr</a>
                    </p>
                </div>
            </div>
        </body>
        </html>
        ";
    }

    private function getWelcomeEmailPlainText($name)
    {
        return "Bienvenue sur HelloCard, $name !\n\nVotre compte est actif.\n\nAccédez à votre espace : https://hellocard.ecographiste.fr/dashboard\n\nBesoin d'aide ? contact@hellocard.ecographiste.fr";
    }

    private function getInvoiceEmailTemplate($name, $data)
    {
        return "
        <!DOCTYPE html>
        <html>
        <head><meta charset='UTF-8'></head>
        <body style='font-family: Arial, sans-serif; line-height: 1.6; color: #333;'>
            <div style='max-width: 600px; margin: 0 auto; padding: 20px;'>
                <div style='background: #667eea; padding: 40px 30px; text-align: center; border-radius: 10px 10px 0 0;'>
                    <h1 style='color: white; margin: 0;'>Votre facture HelloCard</h1>
                </div>
                <div style='background: #ffffff; padding: 40px 30px; border: 1px solid #e0e0e0; border-top: none; border-radius: 0 0 10px 10px;'>
                    <p>Bonjour <strong>{$name}</strong>,</p>
                    <p>Merci pour votre commande ! Votre facture est en pièce jointe.</p>
                    <div style='background: #f8f9fa; padding: 25px; border-radius: 8px; margin: 30px 0;'>
                        <table style='width: 100%;'>
                            <tr><td>Facture n° :</td><td style='text-align: right;'><strong>{$data['number']}</strong></td></tr>
                            <tr><td>Date :</td><td style='text-align: right;'><strong>{$data['date']}</strong></td></tr>
                            <tr><td>Montant TTC :</td><td style='text-align: right; color: #667eea; font-size: 20px;'><strong>{$data['amount']}€</strong></td></tr>
                        </table>
                    </div>
                    <p style='font-size: 13px; color: #666;'>Cordialement,<br>L'équipe HelloCard</p>
                </div>
            </div>
        </body>
        </html>
        ";
    }

    private function getInvoiceEmailPlainText($name, $data)
    {
        return "Bonjour $name,\n\nFacture n°{$data['number']}\nDate : {$data['date']}\nMontant : {$data['amount']}€\n\nCordialement,\nL'équipe HelloCard";
    }

    private function getPasswordResetTemplate($resetLink)
    {
        return "
        <!DOCTYPE html>
        <html>
        <head><meta charset='UTF-8'></head>
        <body style='font-family: Arial, sans-serif; line-height: 1.6; color: #333;'>
            <div style='max-width: 600px; margin: 0 auto; padding: 20px;'>
                <div style='background: #667eea; padding: 40px 30px; text-align: center; border-radius: 10px 10px 0 0;'>
                    <h1 style='color: white; margin: 0;'>Réinitialisation de mot de passe</h1>
                </div>
                <div style='background: #ffffff; padding: 40px 30px; border: 1px solid #e0e0e0; border-top: none; border-radius: 0 0 10px 10px;'>
                    <p>Vous avez demandé à réinitialiser votre mot de passe.</p>
                    <div style='text-align: center; margin: 40px 0;'>
                        <a href='{$resetLink}' style='background: #667eea; color: white; padding: 16px 40px; text-decoration: none; border-radius: 8px; display: inline-block; font-weight: bold;'>
                            Réinitialiser mon mot de passe
                        </a>
                    </div>
                    <p style='background: #fff3cd; padding: 15px; border-radius: 5px;'>⚠️ Ce lien expire dans 1 heure.</p>
                </div>
            </div>
        </body>
        </html>
        ";
    }
}
