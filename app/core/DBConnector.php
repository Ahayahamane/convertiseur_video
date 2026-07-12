<?php

namespace app\core;

use Exception;

/**
 * Gère la connexion unique à la base de données.
 * Utilise le modèle Singleton afin d'éviter la création
 * de plusieurs connexions PDO pendant l'exécution de l'application.
 */

class DBConnector
{
    private static ?DBConnector $instance = null;
    private \PDO $connection;

    /**
     * Initialise la connexion à la base de données.
     * Le constructeur est privé afin d'empêcher l'instanciation directe
     * de la classe et de forcer l'utilisation de l'instance unique.
     */
    private function __construct()
    {
        try {
            $this->connection = new \PDO(
                "mysql:dbname=" . $_ENV['DB_NAME'] . "; host=" . $_ENV['DB_HOST'] . "; charset=utf8",
                $_ENV['DB_LOGIN'],
                $_ENV['DB_PASSWORD']
            );
        } catch (Exception $e) {
            throw new \RuntimeException('Erreur de connexion à la BDD', 0, $e);
        }
    }

    /**
     * Récupère l'unique instance de connexion à la base de données.
     *
     * Crée l'instance si elle n'existe pas encore puis la retourne
     * pour les utilisations suivantes.
     */
    public static function getInstance(): DBConnector
    {
        if (self::$instance === null) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    /**
     * Accède à la connexion PDO active.
     *
     * @return \PDO Connexion utilisée pour effectuer les requêtes SQL.
     */
    public function getConnection(): \PDO
    {
        return $this->connection;
    }
}
