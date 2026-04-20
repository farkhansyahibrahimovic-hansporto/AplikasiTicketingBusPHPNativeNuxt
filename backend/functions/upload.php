<?php

function uploadFile($file, $folder, $allowed = ['jpg','jpeg','png'])
{
    if ($file['error'] !== 0) return null;

    $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    if (!in_array($ext, $allowed)) return null;

    $filename = uniqid() . '.' . $ext;
    $path = UPLOAD_PATH . $folder . '/';

    if (!is_dir($path)) {
        mkdir($path, 0777, true);
    }

    move_uploaded_file($file['tmp_name'], $path . $filename);

    return $filename;
}
