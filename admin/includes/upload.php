<?php
/**
 * admin/includes/upload.php
 *
 * Shared, hardened handling for the room-image upload used by
 * add-room.php and edit-room.php. Validates extension, real MIME
 * type (via finfo, not the client-supplied Content-Type), and file
 * size, then generates a random filename instead of trusting the
 * name the browser sent - so nothing about the original filename
 * (including any path-traversal characters or a disguised .php
 * extension) ever reaches the filesystem or the database.
 *
 * The `rooms.image` column still just stores a plain filename string,
 * exactly as before - only how that filename is produced changes.
 */

if (!defined('ADMIN_PANEL')) {
    http_response_code(403);
    exit('Direct access not permitted.');
}

const ROOM_IMAGE_ALLOWED_EXTENSIONS = ['jpg', 'jpeg', 'png', 'webp'];
const ROOM_IMAGE_ALLOWED_MIME_TYPES = [
    'image/jpeg' => ['jpg', 'jpeg'],
    'image/png'  => ['png'],
    'image/webp' => ['webp'],
];
const ROOM_IMAGE_MAX_BYTES = 5 * 1024 * 1024; // 5MB

/**
 * Validate and move an uploaded room image.
 *
 * @param array $file  A single entry from $_FILES (e.g. $_FILES['image'])
 * @param string $destDir  Absolute or relative path to uploads/rooms/
 * @return array{ok:bool, filename:?string, error:?string}
 */
function handle_room_image_upload(array $file, string $destDir): array
{
    if (!isset($file['error']) || $file['error'] !== UPLOAD_ERR_OK) {
        return ['ok' => false, 'filename' => null, 'error' => 'The image failed to upload. Please try again.'];
    }

    if ($file['size'] <= 0 || $file['size'] > ROOM_IMAGE_MAX_BYTES) {
        return ['ok' => false, 'filename' => null, 'error' => 'Image must be smaller than 5MB.'];
    }

    // Never trust the client-supplied filename or its extension directly -
    // only use it to look up a whitelisted extension.
    $originalName = basename($file['name']);
    $ext = strtolower(pathinfo($originalName, PATHINFO_EXTENSION));

    if (!in_array($ext, ROOM_IMAGE_ALLOWED_EXTENSIONS, true)) {
        return ['ok' => false, 'filename' => null, 'error' => 'Only JPG, PNG, or WEBP images are allowed.'];
    }

    // Verify the actual file content, not the extension or the
    // browser-supplied Content-Type header (both are trivial to fake).
    $finfo = finfo_open(FILEINFO_MIME_TYPE);
    $realMime = finfo_file($finfo, $file['tmp_name']);
    finfo_close($finfo);

    if (!isset(ROOM_IMAGE_ALLOWED_MIME_TYPES[$realMime]) ||
        !in_array($ext, ROOM_IMAGE_ALLOWED_MIME_TYPES[$realMime], true)
    ) {
        return ['ok' => false, 'filename' => null, 'error' => 'The uploaded file is not a valid image.'];
    }

    if (!getimagesize($file['tmp_name'])) {
        return ['ok' => false, 'filename' => null, 'error' => 'The uploaded file is not a valid image.'];
    }

    // Generate a random filename - never reuse anything from the client.
    $newFilename = bin2hex(random_bytes(16)) . '.' . $ext;
    $destPath = rtrim($destDir, '/') . '/' . $newFilename;

    if (!move_uploaded_file($file['tmp_name'], $destPath)) {
        return ['ok' => false, 'filename' => null, 'error' => 'Could not save the uploaded image.'];
    }

    return ['ok' => true, 'filename' => $newFilename, 'error' => null];
}
