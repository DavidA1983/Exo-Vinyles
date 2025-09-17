<?php
require("connect.php");

$requete = $db->query("
        SELECT * 
        FROM disc d
        JOIN artist a ON a.artist_id=d.artist_id;
    ");
$tableau = $requete->fetchAll();


require("header.php");
?>

<h1 class="mb-4">Liste des disques (<?= count($tableau) ?>)</h1>

<div class="container">
    <div class="row">
        <?php foreach ($tableau as $disc): ?>
            <div class="col-4 mb-3">
                <div>
                    <img src="/pictures/<?= $disc["disc_picture"] ?>" alt="" width="100%">
                </div>
                <div class="fw-bold">
                    <?= $disc["disc_title"] ?>
                </div>
                <div class="fw-bold">
                    <?= $disc["artist_name"] ?>
                </div>
                <div>
                    Label: <?= $disc["disc_label"] ?>
                </div>
                <div>
                    Year: <?= $disc["disc_year"] ?>
                </div>
                <div>
                    Genre: <?= $disc["disc_genre"] ?>
                </div>
                <div>
                    <a href="details.php?id=<?= $disc["disc_id"] ?>" class="btn btn-primary">
                        Afficher les détails
                    </a>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</div>
<div>
    <a href="add_form.php?id=<?= $disc["disc_id"] ?>" class="btn btn-primary">
        Ajout
    </a>
</div>

<?php
require("footer.php");
?>