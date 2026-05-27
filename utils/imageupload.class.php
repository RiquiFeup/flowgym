<?php

declare(strict_types=1);

class ImageUpload
{
    public static function saveProfilePhoto(int $userId): ?string
    {
        return self::saveUploadedImage('photo', __DIR__ . '/../assets/', 'profile-' . $userId . '-');
    }

    public static function saveManagedAccountPhoto(): ?string
    {
        return self::saveUploadedImage('photo', __DIR__ . '/../assets/', 'profile-admin-');
    }

    public static function saveEquipmentPhoto(int $equipmentId): ?string
    {
        $filename = self::saveUploadedImage('photo', __DIR__ . '/../assets/equipment/', 'equip_' . $equipmentId . '-');
        return $filename !== null ? 'equipment/' . $filename : null;
    }

    public static function getUploadError(string $field, ?string $photo, string $label): ?string
    {
        if (!isset($_FILES[$field])) {
            return null;
        }

        $error = (int)$_FILES[$field]['error'];
        if ($error === UPLOAD_ERR_NO_FILE) {
            return null;
        }

        if ($error === UPLOAD_ERR_INI_SIZE || $error === UPLOAD_ERR_FORM_SIZE) {
            return $label . ' must be smaller than 2 MB.';
        }

        if ($error !== UPLOAD_ERR_OK || $photo === null) {
            return 'Please upload a valid JPEG, PNG or GIF ' . strtolower($label) . '.';
        }

        return null;
    }

    private static function saveUploadedImage(string $field, string $directory, string $prefix): ?string
    {
        if (!isset($_FILES[$field]) || $_FILES[$field]['error'] !== UPLOAD_ERR_OK) {
            return null;
        }

        $original = self::createImageFromUpload((string)$_FILES[$field]['tmp_name']);
        if ($original === null) {
            return null;
        }

        $width = imagesx($original);
        $height = imagesy($original);
        $mediumWidth = $width;
        $mediumHeight = $height;

        if ($mediumWidth > 400) {
            $mediumWidth = 400;
            $mediumHeight = (int)round($height * ($mediumWidth / $width));
        }

        $medium = imagecreatetruecolor($mediumWidth, $mediumHeight);
        imagecopyresized($medium, $original, 0, 0, 0, 0, $mediumWidth, $mediumHeight, $width, $height);

        if (!is_dir($directory) && !mkdir($directory, 0755, true)) {
            return null;
        }

        $filename = $prefix . bin2hex(random_bytes(4)) . '.jpg';
        return imagejpeg($medium, $directory . $filename) ? $filename : null;
    }

    private static function createImageFromUpload(string $path): ?GdImage
    {
        $original = @imagecreatefromjpeg($path);
        if (!$original) {
            $original = @imagecreatefrompng($path);
        }
        if (!$original) {
            $original = @imagecreatefromgif($path);
        }

        return $original ?: null;
    }
}
