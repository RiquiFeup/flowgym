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

        $path = (string)$_FILES[$field]['tmp_name'];
        $type = self::getImageType($path);
        if ($type === null) {
            return null;
        }

        $original = self::createImageFromUpload((string)$_FILES[$field]['tmp_name']);
        if ($original === null) {
            return self::saveOriginalUpload($path, $directory, $prefix, $type);
        }

        if (!is_dir($directory) && !mkdir($directory, 0755, true)) {
            return null;
        }

        $filename = $prefix . bin2hex(random_bytes(4)) . '.jpg';
        if (self::saveResizedJpeg($original, $directory . $filename)) {
            return $filename;
        }

        return self::saveOriginalUpload($path, $directory, $prefix, $type);
    }

    private static function saveResizedJpeg($original, string $path): bool
    {
        if (!function_exists('imagesx') || !function_exists('imagecreatetruecolor') || !function_exists('imagejpeg')) {
            return false;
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

        return imagejpeg($medium, $path);
    }

    private static function saveOriginalUpload(string $path, string $directory, string $prefix, int $type): ?string
    {
        if (!is_dir($directory) && !mkdir($directory, 0755, true)) {
            return null;
        }

        $extension = self::getImageExtension($type);
        if ($extension === null) {
            return null;
        }

        $filename = $prefix . bin2hex(random_bytes(4)) . '.' . $extension;
        return move_uploaded_file($path, $directory . $filename) ? $filename : null;
    }

    private static function getImageType(string $path): ?int
    {
        if (function_exists('finfo_file')) {
            $finfo = finfo_open(FILEINFO_MIME_TYPE);
            $mime  = $finfo ? finfo_file($finfo, $path) : false;
            if ($finfo) finfo_close($finfo);
            $allowed = array('image/jpeg', 'image/png', 'image/gif');
            if ($mime === false || !in_array($mime, $allowed, true)) {
                return null;
            }
        }

        $info = @getimagesize($path);
        if ($info === false) {
            return null;
        }

        $type = (int)$info[2];
        return self::getImageExtension($type) !== null ? $type : null;
    }

    private static function getImageExtension(int $type): ?string
    {
        if ($type === IMAGETYPE_JPEG) {
            return 'jpg';
        }

        if ($type === IMAGETYPE_PNG) {
            return 'png';
        }

        if ($type === IMAGETYPE_GIF) {
            return 'gif';
        }

        return null;
    }

    private static function createImageFromUpload(string $path)
    {
        if (
            !function_exists('imagecreatefromjpeg') &&
            !function_exists('imagecreatefrompng') &&
            !function_exists('imagecreatefromgif')
        ) {
            return null;
        }

        $original = null;
        if (function_exists('imagecreatefromjpeg')) {
            $original = @imagecreatefromjpeg($path);
        }
        if ($original === null) {
            $original = false;
        }
        if (!$original && function_exists('imagecreatefrompng')) {
            $original = @imagecreatefrompng($path);
        }
        if (!$original && function_exists('imagecreatefromgif')) {
            $original = @imagecreatefromgif($path);
        }

        return $original ?: null;
    }
}
