<?php
var_dump($_POST);

/* REGLAGES */
$maxFileSize = 1_200_000;
$allowedExtensions = ["jpeg", "jpg", "png", "webp"];
$allowedMimes = ["image/jpeg", 'image/png', "image/webp"];
/* REGLAGES */


$file = $_FILES["carte_identite"];
$arrayExtension = explode(".", $file["name"]);
$extension = $arrayExtension[count($arrayExtension) - 1];

if ($file["size"] > $maxFileSize || $file["size"] < 1) {
    echo "Fichier trop gros";
    die;
}

if (!in_array($file["type"], $allowedMimes) || !in_array($extension, $allowedExtensions)) {
    echo "Format d'image non pris en charge";
    die;
}

if ($file["error"] !== 0) {
    echo "Une erreur est survenue";
    die;
}

$fileName = bin2hex(random_bytes(16)) . "-" . time() . ".$extension";
move_uploaded_file($file["tmp_name"], "./assets/images/uploads/" . $fileName);

var_dump($fileName);
var_dump($_FILES);
