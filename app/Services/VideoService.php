<?php

namespace App\Services;

use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\URL;

class VideoService
{
    /**
     * Genera una URL temporal firmada para un video almacenado en R2.
     * Esto impide que el enlace sea compartido y expire después de cierto tiempo.
     *
     * @param string $path Ruta del archivo en el bucket (ej: 'cursos/clase-1.mp4')
     * @param int $minutes Minutos de validez de la URL (default 20)
     * @return string
     */
    public function getSecureVideoUrl(string $path, int $minutes = 20): string
    {
        // Usamos el disco 'r2' configurado en config/filesystems.php
        return Storage::disk('r2')->temporaryUrl(
            $path,
            now()->addMinutes($minutes)
        );
    }
}
