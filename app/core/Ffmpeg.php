<?php

namespace app\core;

class Ffmpeg
{
    private string $ffmpegPath;
    private string $ffprobePath;

    public function __construct()
    {
        $this->ffmpegPath = ROOT . '/tools/ffmpeg/bin/ffmpeg.exe';
        $this->ffprobePath = ROOT . '/tools/ffmpeg/bin/ffprobe.exe';
    }

    public function convert(string $input, string $output): bool
    {
        $command = '"' . $this->ffmpegPath . '" -i "' . $input . '" "' . $output . '"';

        exec($command, $result, $code);

        if ($code === 0) {
            return true;
        } else {
            return false;
        }
    }
}
