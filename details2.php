<?php

require("connect.php");

 $id = $_GET["id"];


    $sql = "
    SELECT * 
    FROM artist
    JOIN disc ON artist.artist_id=disc.artist_id
     WHERE disc_id=?";

$requete = $db->prepare($sql);
    $requete->execute([$id]);

    $artist = $requete->fetch();

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Details</title>
</head>

<body>
    <h1>Details</h1>

    Title : <?= $artist["disc_title"]; ?><br>
    Artist: <?= $artist["artist_name"]; ?><br>
    Year: <?= $artist["disc_year"]; ?><br>
    Genre: <?= $artist["disc_genre"]; ?><br>
    Label: <?= $artist["disc_label"]; ?><br>
    Price: <?= $artist["disc_price"]; ?><br>
    Picture: <?= $artist["disc_picture"]; ?><br>

    <form action="*" method="GET">
        <input type="submit" value="Modifier">
        <input type="submit" value="Supprimer">
        <input type="submit" value="Retour">
    </form>

</body>

</html>