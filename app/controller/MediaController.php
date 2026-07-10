<?php

namespace app\controller;

use app\core\Ffmpeg;
use app\model\MediaModel;

class MediaController extends AbstractController
{
    private array $errors = [];
    private array $validatedData = [];

    public function firstEncode()
    {
        return $this->display_view('/main/videoEncoding.php');
    }

    public function encode()
    {
        $title = trim($_POST['title'] ?? '');
        $summary = trim($_POST['summary'] ?? '');
        $formatDestination = $_POST['format'] ?? '';
        $file = $_FILES['video'] ?? [];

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

                if ($encoder->convert($input, $output)) {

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
                        'format' => $this->validatedData['formatDestination']
                    ]);

                    $_SESSION['message'] = 'La conversion vidéo est terminée';
                    $this->redirect_to('videoList');
                } else {
                    $this->errors['ffmpeg'] = 'La conversion vidéo a échoué';
                }
            } else {
                $this->errors['file'] = 'Impossible de déplacer le fichier';
            }
        }

        return $this->display_view('/main/videoEncoding.php', $this->errors);
    }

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

        return $this->display_view(
            '/main/videoList.php',
            [
                'videos' => $videos,
                'page' => $page
            ]
        );
    }
}
