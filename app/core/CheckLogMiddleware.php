<?php

namespace app\core;

class ChecklogMiddleware
{
    /**
     * Vérifie qu'un utilisateur est connecté avant l'accès.
     *
     * @param bool|null $requires_auth true si la page nécessite une connexion
     */
    public static function check(?bool $requires_auth): void
    {
        if (!$requires_auth) {
            return;
        }


        if (!isset($_SESSION['user'])) {
            
            $_SESSION["message"] = "Vous devez vous connecter pour acceder au reste du site";
            if ($_SERVER['REQUEST_METHOD'] === 'POST') {
                header('Location: ' . $_SERVER['HTTP_REFERER']);
            } else {
                header('Location: ?path=login');
            }
            exit;
        }
    }
}
