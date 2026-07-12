<?php

/**
 * Gère les opérations liées aux utilisateurs enregistrés.
 * Permet la récupération et la création des comptes utilisateurs.
 */

namespace app\model;

use app\model\AbstractModel;

class UserModel extends AbstractModel
{
    const tableName = 'users';

    private $login;
    private $email;
    private $password;
    private $resetToken;
    private $resetTokenExpire;

    /**
     * Retourne la valeur d'un attribut de l'objet.
     *
     * @param string $field Nom de l'attribut recherché.
     *
     * @return mixed Valeur de l'attribut demandé.
     */
    public function get($field)
    {
        if (property_exists($this, $field)) {
            return $this->$field;
        } else {
            return null;
        }
    }

    /**
     * Recherche un utilisateur selon les critères fournis.
     *
     * @param array $filter Critères de recherche.
     *
     * @return object Utilisateur correspondant aux critères.
     */
    public function findBy(array $filter)
    {
        return $this->readOne(UserModel::class, $filter);
    }

    /**
     * Récupère l'ensemble des utilisateurs.
     */
    public function findAll()
    {
        return $this->readMany(UserModel::class);
    }

    /**
     * Enregistre un nouvel utilisateur en base de données.
     *
     * @param array $params Données du nouvel utilisateur.
     */
    public function registerUser(array $params)
    {
        $this->create(UserModel::class, $params);
    }

    /**
     * Enregistre un token temporaire de réinitialisation du mot de passe
     *
     * @param int $id = identifiant numérique interne utilisé pour les mises à jour ;
     * @param string $token = token généré pour la réinitialisation
     * @param string $expire = date d'expiration du token
     */
    public function saveResetToken(int $id, string $token, string $expire)
    {
        return $this->update(UserModel::class, ['resetToken' => $token, 'resetTokenExpire' => $expire], $id);
    }

    /**
     * Modification du mot de passe d'un utilisateur.
     *
     * Supprime également les informations liées à la
     * réinitialisation afin de rendre le lien inutilisable.
     *
     * @param int $id = identifiant numérique interne utilisé pour les mises à jour ;
     * @param string $password = nouveau mot de passe hashé
     */
    public function updatePassword(int $id, string $password)
    {
        return $this->update(UserModel::class, ['password' => $password, 'resetToken' => null, 'resetTokenExpire' => null], $id);
    }
}
