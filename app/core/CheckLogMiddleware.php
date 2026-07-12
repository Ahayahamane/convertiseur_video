<?php

namespace app\core;

class ChecklogMiddleware
{
    /**
     * Vérifie qu'un utilisateur est connecté avant l'accès.
     *
     * @param $requiresAuth true si la page nécessite une connexion
     */
    public static function check(?bool $requiresAuth): void
    {
        if (!$requiresAuth) {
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
