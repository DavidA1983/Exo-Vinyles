<?php

require("connect.php");

 $id = $_GET["id"];


    $sql = "SELECT * 
    FROM artist
    JOIN disc ON artist.artist_id=disc.artist_id
     WHERE disc_id=?";

$requete = $db->prepare($sql);
    $requete->execute([$id]);

    $disc = $requete->fetch();

?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Modifier</title>
</head>

<body>

    <h1>Modifier un Vinyle</h1>

    Title : <?= $ligne["disc_title"]; ?><br>
    Artist: <?= $ligne["artist_name"]; ?><br>
    Year: <?= $ligne["disc_year"]; ?><br>
    Genre: <?= $ligne["disc_genre"]; ?><br>
    Label: <?= $ligne["disc_label"]; ?><br>
    Price: <?= $ligne["disc_price"]; ?><br>
    Picture: <?= $ligne["disc_picture"]; ?><br>

    Picture
    <form action="details.php" method="GET">
        <input type="submit" value="Choisir un fichier"> Aucun fichier choisi
    </form><br>

    <form action="details.php" method="GET">
        <input type="submit" value="Modifier">
        <input type="submit" value="Retour">
    </form>
</body>

</html>