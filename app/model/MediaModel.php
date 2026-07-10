<?php

namespace app\model;

use app\model\AbstractModel;

class MediaModel extends AbstractModel
{
    const tableName = 'videos';

    private $id;
    private $author;
    private $title;
    private $summary;
    private $file;
    private $format;

    public function get($field)
    {
        if (property_exists($this, $field)) {
            return $this->$field;
        }

        return null;
    }

    /**
     * Enregistrement d'un nouveau média
     * @param array $params = données à enregistrer
     */
    public function registerMedia(array $params)
    {
        return $this->create(MediaModel::class, $params);
    }

    /**
     * Récupération des vidéos d'un utilisateur avec pagination
     * @param string $author = login de l'utilisateur
     * @param int $limit = nombre de résultats
     * @param int $offset = nombre de résultats ignorés
     *
     * @return array liste des vidéos
     */
    public function findByAuthor(string $author, int $limit = 10, int $offset = 0)
    {
        return $this->read_many(
            MediaModel::class,
            [],
            [
                'author' => $author
            ],
            [
                'id' => 'DESC'
            ],
            $limit,
            $offset
        );
    }
}
