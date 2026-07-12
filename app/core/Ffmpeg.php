<?php

namespace app\core;

/**
 * Gère les opérations de conversion vidéo avec FFmpeg.
 * Définit les chemins des exécutables nécessaires et fournit
 * les méthodes permettant d'effectuer les conversions.
 */

class Ffmpeg
{
    private string $ffmpegPath;
    private string $ffprobePath;

    /**
 * Initialise les chemins vers les exécutables FFmpeg et FFprobe.
 */
    public function __construct()
    {
        $this->ffmpegPath = ROOT . '/tools/ffmpeg/bin/ffmpeg.exe';
        $this->ffprobePath = ROOT . '/tools/ffmpeg/bin/ffprobe.exe';
    }

    /**
 * Convertit une vidéo vers le format et le codec demandés.
 * Sélectionne l'encodeur vidéo correspondant au codec choisi
 * puis exécute la commande FFmpeg.
 *
 * @param string $input Chemin du fichier vidéo source.
 * @param string $output Chemin du fichier vidéo converti.
 * @param string $codec Codec utilisé pour l'encodage vidéo.
 *
 * Retourne une erreur si la conversion échoue.
 */
    public function convert(string $input, string $output, string $codec): bool
    {
        $codecOptions = '';

        switch ($codec) {

            case 'h264':
                $videoCodec = 'libx264';
                break;

            case 'h265':
                $videoCodec = 'libx265';
                break;

            case 'av1':
                $videoCodec = 'libaom-av1';
                $codecOptions = '-cpu-used 8';
                break;

            default:
                return false;
        }


        $command = '"' . $this->ffmpegPath . '"'
            . ' -i "' . $input . '"'
            . ' -c:v ' . $videoCodec
            . ' ' . $codecOptions
            . ' "' . $output . '" 2>&1';


        exec($command, $result, $code);


        if ($code !== 0) {
            error_log(
        date('Y-m-d H:i:s')
        . " - Erreur FFmpeg : "
        . implode("\n", $result)
        . PHP_EOL,
        3,
        ROOT . '/app/logs/ffmpeg_errors.log'
    );

    return false;
        }


        return true;
    }
}
