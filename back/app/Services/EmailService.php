<?php

/**
 * @file EmailService.php
 * @brief Email service using Brevo API
 * @author HelloCard Team
 */

namespace App\Services;

require_once __DIR__ . '/../../vendor/autoload.php';
require_once __DIR__ . '/../../config/env.php';

use Brevo\Client\Configuration;
use Brevo\Client\Api\TransactionalEmailsApi;
use Brevo\Client\Model\SendSmtpEmail;
use GuzzleHttp\Client;
use Exception;

/**
 * EmailService class
 * Handles email sending via Brevo API
 */
class EmailService
{
    /**
     * @var TransactionalEmailsApi Brevo API instance
     */
    private $apiInstance;

    /**
     * @var string Default sender email
     */
    private $fromEmail;

    /**
     * @var string Default sender name
     */
    private $fromName;

    /**
     * Constructor
     * Initialize Brevo API with credentials from .env
     * @throws Exception If API key is missing
     */
    public function __construct()
    {
        $apiKey = $_ENV['BREVO_API_KEY'] ?? null;

        if (!$apiKey) {
            throw new Exception('BREVO_API_KEY not found in .env file');
        }

        // Configure Brevo API
        $config = Configuration::getDefaultConfiguration()->setApiKey('api-key', $apiKey);
        $this->apiInstance = new TransactionalEmailsApi(
            new Client(),
            $config
        );

        $this->fromEmail = $_ENV['EMAIL_FROM'] ?? 'no-reply@hellocard.ecographiste.fr';
        $this->fromName = $_ENV['EMAIL_FROM_NAME'] ?? 'HelloCard';
    }

    /**
     * Send account confirmation email
     * @param string $toEmail Recipient email address
     * @param string $toName Recipient name
     * @param string $confirmationToken Unique confirmation token
     * @return bool True if email sent successfully
     * @throws Exception If sending fails
     */
    public function sendConfirmationEmail(string $toEmail, string $toName, string $confirmationToken): bool
    {
        $appUrl = $_ENV['APP_URL'] ?? 'https://hellocard.ecographiste.fr';
        $confirmationUrl = $appUrl . '/confirm-email?token=' . urlencode($confirmationToken);

        $sendSmtpEmail = new SendSmtpEmail([
            'sender' => [
                'name' => $this->fromName,
                'email' => $this->fromEmail
            ],
            'to' => [[
                'email' => $toEmail,
                'name' => $toName
            ]],
            'subject' => 'Confirmez votre inscription sur HelloCard',
            'htmlContent' => $this->getConfirmationEmailTemplate($toName, $confirmationUrl)
        ]);

        try {
            $result = $this->apiInstance->sendTransacEmail($sendSmtpEmail);
            return true;
        } catch (Exception $e) {
            error_log('Brevo API Error: ' . $e->getMessage());
            throw new Exception('Failed to send confirmation email: ' . $e->getMessage());
        }
    }

    /**
     * Get HTML template for confirmation email
     * @param string $userName User name
     * @param string $confirmationUrl Confirmation URL
     * @return string HTML email template
     */
    private function getConfirmationEmailTemplate(string $userName, string $confirmationUrl): string
    {
        return <<<HTML
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Confirmez votre inscription</title>
</head>
<body style="font-family: Arial, sans-serif; line-height: 1.6; color: #333; max-width: 600px; margin: 0 auto; padding: 20px;">
    <div style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); padding: 30px; text-align: center; border-radius: 10px 10px 0 0;">
        <h1 style="color: white; margin: 0; font-size: 28px;">🎴 HelloCard</h1>
    </div>
    
    <div style="background: #f9f9f9; padding: 30px; border-radius: 0 0 10px 10px;">
        <h2 style="color: #667eea; margin-top: 0;">Bienvenue sur HelloCard !</h2>
        
        <p>Bonjour <strong>{$userName}</strong>,</p>
        
        <p>Merci de vous être inscrit sur HelloCard, votre générateur de cartes de visite professionnel !</p>
        
        <p>Pour activer votre compte et commencer à créer vos cartes de visite, veuillez confirmer votre adresse email en cliquant sur le bouton ci-dessous :</p>
        
        <div style="text-align: center; margin: 30px 0;">
            <a href="{$confirmationUrl}" 
               style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); 
                      color: white; 
                      padding: 15px 40px; 
                      text-decoration: none; 
                      border-radius: 5px; 
                      display: inline-block; 
                      font-weight: bold;">
                ✅ Confirmer mon email
            </a>
        </div>
        
        <p style="color: #666; font-size: 14px;">
            Si le bouton ne fonctionne pas, copiez et collez ce lien dans votre navigateur :<br>
            <a href="{$confirmationUrl}" style="color: #667eea; word-break: break-all;">{$confirmationUrl}</a>
        </p>
        
        <hr style="border: none; border-top: 1px solid #ddd; margin: 30px 0;">
        
        <p style="color: #666; font-size: 14px;">
            <strong>Note :</strong> Ce lien est valable pendant 24 heures. Si vous n'avez pas demandé cette inscription, vous pouvez ignorer cet email.
        </p>
        
        <p style="color: #666; font-size: 14px; margin-top: 30px;">
            À bientôt sur HelloCard !<br>
            <strong>L'équipe HelloCard</strong>
        </p>
    </div>
    
    <div style="text-align: center; padding: 20px; color: #999; font-size: 12px;">
        <p>
            © 2025 HelloCard - Tous droits réservés<br>
            <a href="{$_ENV['APP_URL']}/rgpd" style="color: #667eea;">Politique de confidentialité</a> | 
            <a href="{$_ENV['APP_URL']}/mentions-legales" style="color: #667eea;">Mentions légales</a>
        </p>
    </div>
</body>
</html>
HTML;
    }

    /**
     * Send invoice email with PDF attachment
     * @param string $toEmail Recipient email
     * @param string $toName Recipient name
     * @param string $invoiceNumber Invoice number
     * @param string $pdfPath Path to PDF file
     * @return bool True if sent successfully
     * @throws Exception If sending fails
     */
    public function sendInvoiceEmail(string $toEmail, string $toName, string $invoiceNumber, string $pdfPath): bool
    {
        // TODO: Implement invoice email
        // For now, just a placeholder
        return true;
    }
}
