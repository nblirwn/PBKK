<?php

namespace App\Libraries;

use RuntimeException;


class FileUploader
{
    public const MAX_SIZE = 2 * 1024 * 1024; 

    public static function path(string $folder, string $filename): string
    {
        return WRITEPATH . 'uploads/' . $folder . '/' . $filename;
    }

    
    public function storeImage($file, string $folder): string
    {
        if (! $file->isValid()) {
            throw new RuntimeException('Unggahan tidak valid.');
        }

        if ($file->getSizeByUnit('b') > self::MAX_SIZE) {
            throw new RuntimeException('Ukuran file maksimal 2 MB.');
        }

        $allowed = ['image/png', 'image/jpeg', 'image/jpg', 'image/webp'];

        
        
        $mime = $file->getMimeType();

        if (! in_array($mime, $allowed, true)) {
            throw new RuntimeException('File harus berupa gambar (PNG/JPG/WebP).');
        }

        $ext = strtolower($file->guessExtension());
        $ext = in_array($ext, ['png', 'jpg', 'jpeg', 'webp'], true) ? $ext : 'png';

        if (! is_dir(self::path($folder, ''))) {
            mkdir(self::path($folder, ''), 0755, true);
        }

        $filename = bin2hex(random_bytes(10)) . '.' . $ext;
        $file->move(self::path($folder, ''), $filename);

        return $filename;
    }
}
