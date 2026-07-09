<?php

namespace app\model;

use app\class\Repository;
use app\model\AbstractModel;
use app\class\User;

class UserModel extends AbstractModel
{
    const tableName = 'users';

    private $login;
    private $email;
    private $password;

    /**
     * Retourne la valeur d'un attribut de l'objet.
     * @param string $field = Nom de l'attribut à retourner.
     * 
     * @return mixed la valeur de l'attribut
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
     *récupération d'un utilisateur 
     *@param array $filter = filtres de recherche
     *
     *@return object l'utilisateur sous forme d'objet
     */

    public function find_by(array $filter)
    {
        return $this->read_one(UserModel::class, $filter);
    }

    public function find_all()
    {
        return $this->read_many(UserModel::class);
    }

    /**
     *enregistrement d'un nouvel utilisateur
     *@param $params: un tableau contenet les valeurs à enregistrer
     */

    public function register_user(array $params)
    {
        var_dump($_POST);
        $this->create(UserModel::class, $params);
    }

    /**
     *suppression d'un utilisateur
     *@param array $target: l'utilisateur a supprimer
     */

    // public function delete_user(array $target)
    // {
    //     $this->remove(UserModel::class, $target);
    // }

}
