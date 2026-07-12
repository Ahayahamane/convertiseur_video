<?php

namespace app\model;

use app\model\AbstractModel;

/**
 * Représente la gestion des vidéos enregistrées dans l'application.
 * Permet la création, la récupération, la modification et la suppression
 * des médias en base de données.
 */

class MediaModel extends AbstractModel
{
    const tableName = 'videos';

    private $id;
    private $author;
    private $title;
    private $summary;
    private $file;
    private $format;
    private $codec;

    /**
     * Retourne la valeur d'un attribut de l'objet.
     *
     * @param string $field Nom de l'attribut recherché.
     */
    public function get($field)
    {
        if (property_exists($this, $field)) {
            return $this->$field;
        }

        return null;
    }

    /**
     * Enregistre un nouveau média en base de données.
     *
     * @param array $params Données du média à enregistrer.
     */
    public function registerMedia(array $params)
    {
        return $this->create(MediaModel::class, $params);
    }

    /**
     * Récupère les vidéos appartenant à un utilisateur.
     * Les résultats sont triés et limités afin de permettre
     * une navigation par pagination.
     *
     * @param string $author Identifiant de l'utilisateur propriétaire des vidéos.
     * @param int $limit Nombre de résultats à récupérer.
     * @param int $offset Nombre de résultats ignorés avant la récupération.
     */
    public function findByAuthor(string $author, int $limit = 10, int $offset = 0)
    {
        return $this->readMany(MediaModel::class, [], ['author' => $author], ['id' => 'DESC'], $limit, $offset);
    }

    /**
     * Recherche une vidéo grâce à son identifiant.
     *
     * @param int $id Identifiant de la vidéo recherchée.
     */
    public function findById(int $id)
    {
        return $this->readOne(MediaModel::class, ['id' => $id]);
    }

    /**
     * Modifie les informations d'un média existant.
     *
     * @param int $id Identifiant de la vidéo à modifier.
     * @param array $params Nouvelles données à enregistrer.
     */
    public function updateMedia(int $id, array $params)
    {
        return $this->update(MediaModel::class, $params, $id);
    }


    /**
     * Supprime un média de la base de données.
     *
     * @param int $id Identifiant de la vidéo à supprimer.
     */
    public function deleteMedia(int $id)
    {
        return $this->remove(MediaModel::class, ['id' => $id]);
    }
}
