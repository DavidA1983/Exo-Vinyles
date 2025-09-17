<?php

require("connect.php");

$requete = $db->query("
    SELECT * 
    FROM artist
    JOIN disc ON artist.artist_id=disc.artist_id
    ;");
$tableau = $requete->fetchAll();

?>



<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>
    <title>Document</title>
    </head>

    <body>

        <h1>Liste des disques</h1>
        <form action="*" method="GET">
            <input type="submit" value="Ajouter">
        </form>

        <table border="1">

            <?php foreach ($tableau as $artiste): ?>

                <tr>
                    <td>
                        <img width=100px src="/Images/<?= $artiste["disc_picture"]; ?>">
                    </td>
                    <td>
                        <?= $artiste["disc_title"]; ?><br>
                        <?= $artiste["artist_name"]; ?><br>
                        Label:<?= $artiste["disc_label"]; ?><br>
                        Year:<?= $artiste["disc_year"]; ?><br>
                        Genre:<?= $artiste["disc_genre"]; ?><br>
                     <a href="details.php?id=<?= $artist["disc_id"] ?>">Detail
                     </a>
                    </td>
                </tr>

            <?php endforeach; ?>

        </table>

    </body>

</html>