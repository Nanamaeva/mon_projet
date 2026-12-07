
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Photo d'identité</title>
</head>
<body>

<h2>Téléverser une photo d'identité</h2>

<form action="upload.php"
      method="POST"
      enctype="multipart/form-data">

    <label>Choisir une photo :</label>

    <input type="file"
           name="photo"
           accept="image/jpeg,image/png"
           required>

    <br><br>

    <button type="submit">Envoyer la photo</button>

</form>

</body>
</html>
