
<?php

// Vérifier si un fichier a été envoyé
if (!isset($_FILES["photo"])) {
    die("Aucun fichier envoyé !");
}

$fichier = $_FILES["photo"];

// Vérifier les erreurs d'envoi
if ($fichier["error"] !== UPLOAD_ERR_OK) {
    die("Erreur lors du téléversement !");
}

// Vérifier la taille : 2 Mo maximum
$tailleMax = 2 * 1024 * 1024;

if ($fichier["size"] > $tailleMax) {
    die("La photo dépasse 2 Mo !");
}

// Vérifier que le fichier est bien une image
$finfo = new finfo(FILEINFO_MIME_TYPE);
$typeMime = $finfo->file($fichier["tmp_name"]);

// Types MIME autorisés
$typesAutorises = [
    "image/jpeg" => "jpg",
    "image/png"  => "png"
];

if (!array_key_exists($typeMime, $typesAutorises)) {
    die("Format non autorisé ! JPEG ou PNG uniquement.");
}

// Vérifier également la validité de l'image
if (getimagesize($fichier["tmp_name"]) === false) {
    die("Le fichier n'est pas une image valide !");
}

// Générer un nom de fichier aléatoire
$extension = $typesAutorises[$typeMime];

$nomFichier = bin2hex(random_bytes(16)) . "." . $extension;

// Créer le dossier si nécessaire
$dossier = __DIR__ . "/uploads/";

if (!is_dir($dossier)) {
    mkdir($dossier, 0755, true);
}

// Déplacer le fichier
$destination = $dossier . $nomFichier;

if (move_uploaded_file($fichier["tmp_name"], $destination)) {
    echo "Photo envoyée avec succès !";
    echo "<br>Nom du fichier : ";
    echo htmlspecialchars($nomFichier);
} else {
    echo "Erreur lors de l'enregistrement de la photo.";
}

?>
