<?php

namespace app\controller;

use app\core\Ffmpeg;
use app\model\MediaModel;

class MediaController extends AbstractController
{
    private array $errors = [];
    private array $validatedData = [];

    /**
     * Affiche le formulaire d'encodage vidéo vierge.
     *
     * Affiche la vue contenant le formulaire d'encodage.
     */
    public function firstEncode()
    {
        return $this->displayView('/main/videoEncoding.php');
    }

    /**
     * Traite les données soumises lors de l'encodage d'une vidéo.
     * Valide les champs du formulaire, vérifie le fichier envoyé,
     * lance la conversion avec FFmpeg puis enregistre les informations
     * de la vidéo convertie en base de données.
     *
     * Affiche le formulaire en cas d'erreur de validation ou redirige
     * vers la liste des vidéos après une conversion réussie.
     */
    public function encode()
    {
        $title = trim($_POST['title'] ?? '');
        $summary = trim($_POST['summary'] ?? '');
        $formatDestination = $_POST['format'] ?? '';
        $file = $_FILES['video'] ?? [];
        $codec = $_POST['codec'] ?? '';

        if (empty($title)) {
            $this->errors['title'] = 'Le titre est obligatoire';
        } else {
            $this->validatedData['title'] = $title;
        }

        if (empty($summary)) {
            $this->errors['summary'] = 'Le résumé est obligatoire';
        } else {
            $this->validatedData['summary'] = $summary;
        }

        if (empty($formatDestination)) {
            $this->errors['format'] = 'Veuillez choisir un format de conversion';
        } else {
            $this->validatedData['formatDestination'] = $formatDestination;
        }

        if (empty($codec)) {
            $this->errors['codec'] = 'Veuillez choisir un codec';
        } else {
            if ($formatDestination === 'webm' && in_array($codec, ['h264', 'h265'])) {
                $this->errors['codec'] = 'Le format WebM est uniquement compatible avec le codec AV1';
            } else {
                $this->validatedData['codec'] = $codec;
            }
        }

        $this->validateVideo($file);

        if (empty($this->errors)) {

            $fileName = uniqid('video_', true) . '.' . strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));

            $input = MEDIAS . '/videos/uploads/' . $fileName;

            if (move_uploaded_file($file['tmp_name'], $input)) {

                $output = MEDIAS . '/videos/converted/'
                    . pathinfo($fileName, PATHINFO_FILENAME)
                    . '.'
                    . $this->validatedData['formatDestination'];

                $encoder = new Ffmpeg();

                if ($encoder->convert($input, $output, $this->validatedData['codec'])) {

                    $filePath = '/convertiseur_video/public/medias/videos/converted/'
                        . pathinfo($fileName, PATHINFO_FILENAME)
                        . '.'
                        . $this->validatedData['formatDestination'];

                    $mediaModel = new MediaModel();

                    $mediaModel->registerMedia([
                        'author' => $_SESSION['user']->get('login'),
                        'title' => $this->validatedData['title'],
                        'summary' => $this->validatedData['summary'],
                        'file' => $filePath,
                        'format' => $this->validatedData['formatDestination'],
                        'codec' => $this->validatedData['codec']
                    ]);

                    $_SESSION['message'] = 'La conversion vidéo est terminée';
                    $this->redirectTo('videoList');
                } else {
                    $this->errors['ffmpeg'] = 'La conversion vidéo a échoué';
                }
            } else {
                $this->errors['file'] = 'Impossible de déplacer le fichier';
            }
        }

        return $this->displayView('/main/videoEncoding.php', $this->errors);
    }

    /**
     * Vérifie la validité du fichier vidéo envoyé.
     * Contrôle la présence du fichier, les erreurs d'upload,
     * l'extension autorisée ainsi que le type MIME.
     *
     * @param $file Fichier envoyé par le formulaire.
     */
    private function validateVideo(array $file)
    {
        $formatsSource = [
            'mp4',
            'webm'
        ];

        if (!isset($file['tmp_name']) || empty($file['tmp_name'])) {
            $this->errors['file'] = 'Aucun fichier vidéo reçu';
            return;
        }

        if ($file['error'] !== UPLOAD_ERR_OK) {
            $this->errors['file'] = 'Erreur lors de l\'upload du fichier';
            return;
        }

        $extension = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));

        if (!in_array($extension, $formatsSource, true)) {
            $this->errors['file'] = 'Format vidéo source non supporté';
            return;
        }

        $finfo = finfo_open(FILEINFO_MIME_TYPE);
        $mime = finfo_file($finfo, $file['tmp_name']);

        $mimeSource = [
            'video/mp4',
            'video/webm'
        ];

        if (!in_array($mime, $mimeSource, true)) {
            $this->errors['file'] = 'Le fichier envoyé n\'est pas une vidéo valide';
            return;
        }

        $this->validatedData['file'] = $file;
    }

    /**
     * Récupère les vidéos appartenant à l'utilisateur connecté
     * et affiche la liste paginée.
     *
     * Affiche la liste des vidéos de l'utilisateur.
     */
    public function videoList()
    {
        $mediaModel = new MediaModel();

        $page = $_GET['page'] ?? 1;

        $limit = 10;
        $offset = ($page - 1) * $limit;

        $videos = $mediaModel->findByAuthor(
            $_SESSION['user']->get('login'),
            $limit,
            $offset
        );

        return $this->displayView(
            '/main/videoList.php',
            [
                'videos' => $videos,
                'page' => $page
            ]
        );
    }

    /**
     * Vérifie que l'utilisateur connecté est l'auteur de la vidéo,
     * puis affiche le formulaire prérempli avec les informations
     * actuellement enregistrées en base de données.
     *
     * Affiche le formulaire de modification ou redirige vers la
     * liste des vidéos si l'accès est refusé.
     */
    public function firstUpdateMedia()
    {
        $id = (int)($_GET['id'] ?? 0);
        $mediaModel = new MediaModel();
        $video = $mediaModel->findById($id);
        if (empty($video) || $video->get('author') !== $_SESSION['user']->get('login')) {
            $_SESSION['message'] = "Vous n'avez pas la possibilité de modifier cette vidéo";
            $this->redirectTo('videoList');
        }
        return $this->displayView('/main/videoEdit.php', ['video' => $video]);
    }


    /**
     * Valide les informations soumises lors de la modification d'une vidéo.
     * Vérifie les droits de l'utilisateur, contrôle les champs du formulaire
     * puis enregistre les modifications en base de données.
     *
     * Réaffiche le formulaire en cas d'erreur de validation ou redirige
     * vers la liste des vidéos après la mise à jour.
     */
    public function updateMedia()
    {
        $id = $_POST['id'] ?? 0;

        $mediaModel = new MediaModel();

        $video = $mediaModel->findById($id);

        if (
            empty($video) ||
            $video->get('author') !== $_SESSION['user']->get('login')
        ) {
            $_SESSION['message'] = "Vous n'avez pas la possibilité de modifier cette vidéo";
            $this->redirectTo('videoList');
        }


        $title = trim($_POST['title'] ?? '');
        $summary = trim($_POST['summary'] ?? '');


        if (empty($title)) {
            $this->errors['title'] = 'Le titre est obligatoire';
        }

        if (empty($summary)) {
            $this->errors['summary'] = 'Le résumé est obligatoire';
        }


        if (!empty($this->errors)) {

            return $this->displayView(
                '/main/videoEdit.php',
                [
                    'video' => $video,
                    'formData' => [
                        'id' => $id,
                        'title' => htmlspecialchars($title),
                        'summary' => htmlspecialchars($summary)
                    ],
                    'errors' => $this->errors
                ]
            );
        }


        $mediaModel->updateMedia(
            $id,
            [
                'title' => htmlspecialchars($title),
                'summary' => htmlspecialchars($summary)
            ]
        );


        $_SESSION['message'] = 'La vidéo a été modifiée';

        return $this->redirectTo('videoList');
    }


    /**
     * Vérifie que l'utilisateur connecté est l'auteur de la vidéo,
     * puis supprime celle-ci de la base de données.
     *
     * Redirige vers la liste des vidéos avec un message indiquant
     * le résultat de l'opération.
     */
    public function deleteMedia()
    {
        $id = $_GET['id'] ?? 0;
        $mediaModel = new MediaModel();
        $video = $mediaModel->findById($id);

        if (
            empty($video) || $video->get('author') !== $_SESSION['user']->get('login')
        ) {
            $_SESSION['message'] = "Vous n'avez pas la possibilité de supprimer cette vidéo";
            $this->redirectTo('videoList');
        }

        $mediaModel->deleteMedia($id);
        $_SESSION['message'] = 'La vidéo a été supprimée';
        return $this->redirectTo('videoList');
    }
}
