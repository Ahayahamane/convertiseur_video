<?php

namespace app\core;

class Brevo
{
    private string $apiKey;

    /**
     * Initialise la classe avec la clé API Brevo.
     */
    public function __construct()
    {
        $this->apiKey = $_ENV['CLEF_BREVO'];
    }


    /**
     * Envoie un email de réinitialisation du mot de passe.
     *
     * @param string $email = adresse email du destinataire
     * @param string $token = token temporaire de réinitialisation
     *
     * @return bool indique si l'envoi a été accepté par l'API
     */
    public function sendResetPasswordMail(string $email, string $token): bool
    {
        $url = 'https://api.brevo.com/v3/smtp/email';


        $resetLink = 'http://localhost/convertiseur_video/?path=firstChangePassword&token=' . $token;


        $data = [
            'sender' => [
                'name' => $_ENV['BREVO_NAME'],
                'email' => $_ENV['BREVO_EMAIL']
            ],
            'to' => [
                [
                    'email' => $email
                ]
            ],
            'subject' => 'Réinitialisation de votre mot de passe',
            'htmlContent' => '
                <h2>Réinitialisation du mot de passe</h2>
                <p>Vous avez demandé une réinitialisation de votre mot de passe.</p>
                <p>Cliquez sur le lien suivant pour le modifier :</p>
                <a href="' . $resetLink . '">
                    Réinitialiser mon mot de passe
                </a>
                <p>Ce lien est valable pendant une heure.</p>
            '
        ];


        $options = [
            'http' => [
                'method' => 'POST',
                'header' => [
                    'accept: application/json',
                    'api-key: ' . $this->apiKey,
                    'content-type: application/json'
                ],
                'content' => json_encode($data),
                'ignore_errors' => true
            ]
        ];


        $context = stream_context_create($options);


        $response = file_get_contents(
            $url,
            false,
            $context
        );


        if ($response === false || !isset($http_response_header[0])) {
            return false;
        }


        $statusCode = explode(' ', $http_response_header[0])[1];


        return $statusCode == 201;
    }
}
