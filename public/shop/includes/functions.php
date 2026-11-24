<?php
function money(float|string $amount): string
{
    return number_format((float)$amount, 0, '.', ' ') . " so'm";
}

function slugify(string $text): string
{
    $text = iconv('UTF-8', 'ASCII//TRANSLIT', $text) ?: $text;
    $text = strtolower($text);
    $text = preg_replace('/[^a-z0-9]+/', '-', $text);
    return trim($text, '-');
}

function e(?string $value): string
{
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

function validate_uploaded_image(array $file): array
{
    if (!isset($file['error']) || $file['error'] !== UPLOAD_ERR_OK) {
        return [false, "Fayl yuklashda xatolik yuz berdi."];
    }
    if ($file['size'] > 4 * 1024 * 1024) {
        return [false, "Fayl hajmi 4MB dan oshmasligi kerak."];
    }
    $allowedExt = ['jpg', 'jpeg', 'png', 'webp'];
    $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    if (!in_array($ext, $allowedExt, true)) {
        return [false, "Faqat jpg, jpeg, png, webp formatlar qabul qilinadi."];
    }
    $finfo = finfo_open(FILEINFO_MIME_TYPE);
    $mime = finfo_file($finfo, $file['tmp_name']);
    finfo_close($finfo);
    $allowedMime = ['image/jpeg', 'image/png', 'image/webp'];
    if (!in_array($mime, $allowedMime, true)) {
        return [false, "Fayl turi noto'g'ri."];
    }
    return [true, $ext];
}

function store_uploaded_image(array $file, string $ext): string
{
    $filename = bin2hex(random_bytes(16)) . '.' . $ext;
    $destDir = __DIR__ . '/../assets/uploads/';
    $dest = $destDir . $filename;

    $srcInfo = getimagesize($file['tmp_name']);
    if ($srcInfo === false) {
        move_uploaded_file($file['tmp_name'], $dest);
        return $filename;
    }

    [$width, $height, $type] = $srcInfo;
    $maxDim = 1200;
    $ratio = min(1, $maxDim / max($width, $height));
    $newWidth = (int)round($width * $ratio);
    $newHeight = (int)round($height * $ratio);

    $srcImage = match ($type) {
        IMAGETYPE_JPEG => imagecreatefromjpeg($file['tmp_name']),
        IMAGETYPE_PNG => imagecreatefrompng($file['tmp_name']),
        IMAGETYPE_WEBP => imagecreatefromwebp($file['tmp_name']),
        default => false,
    };

    if ($srcImage === false) {
        move_uploaded_file($file['tmp_name'], $dest);
        return $filename;
    }

    $dstImage = imagecreatetruecolor($newWidth, $newHeight);
    if ($type === IMAGETYPE_PNG) {
        imagealphablending($dstImage, false);
        imagesavealpha($dstImage, true);
    }
    imagecopyresampled($dstImage, $srcImage, 0, 0, 0, 0, $newWidth, $newHeight, $width, $height);

    match ($ext) {
        'png' => imagepng($dstImage, $dest),
        'webp' => imagewebp($dstImage, $dest),
        default => imagejpeg($dstImage, $dest, 85),
    };

    imagedestroy($srcImage);
    imagedestroy($dstImage);

    return $filename;
}
