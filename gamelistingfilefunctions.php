<?php
require_once('gamelistingfileconstants.php');
function validateGameImageFile() {
    $file = $_FILES['game_image'] ?? null;
    if (!$file || $file['error'] === UPLOAD_ERR_NO_FILE) return '';
    if ($file['error'] !== UPLOAD_ERR_OK || $file['size'] > GV_MAX_FILE_SIZE) return 'Image upload failed or exceeds 5 MB.';
    $type = (new finfo(FILEINFO_MIME_TYPE))->file($file['tmp_name']);
    return in_array($type, ['image/jpeg','image/png','image/gif'], true) ? '' : 'Please upload a JPEG, PNG or GIF.';
}
function addGameImageReturnPath() {
    if (($_FILES['game_image']['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) return '';
    if (validateGameImageFile() !== '') throw new RuntimeException('Invalid image.');
    $file = $_FILES['game_image'];
    $type = (new finfo(FILEINFO_MIME_TYPE))->file($file['tmp_name']);
    $ext = ['image/jpeg'=>'jpg','image/png'=>'png','image/gif'=>'gif'][$type];
    $path = GV_UPLOAD_PATH . bin2hex(random_bytes(16)) . '.' . $ext;
    if (!move_uploaded_file($file['tmp_name'], __DIR__.'/'.$path)) throw new RuntimeException('Could not save image.');
    return $path;
}
function removeGameImage($path) {
    if (preg_match('~^images/[a-f0-9]{32}\.(jpg|png|gif)$~D', $path) && is_file(__DIR__.'/'.$path)) unlink(__DIR__.'/'.$path);
}
