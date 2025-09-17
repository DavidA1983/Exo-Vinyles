<?php
    require("connect.php");

    $id = $_GET["id"];

    $sql = "SELECT * 
        FROM disc d
        JOIN artist a ON a.artist_id=d.artist_id
        WHERE disc_id=?";

    // var_dump($sql);
    // die;

    $requete = $db->prepare($sql);
    $requete->execute([$id]);

    $disc = $requete->fetch();


require("header.php");

?>


    <div class="container">
        <div class="row">
                <section class="col-4 mb-3">
                    <div>
                        <img src="/pictures/<?= $disc["disc_picture"]?>" alt="" class="img-fluid">
                    </div>
                    <div class="bg-warning">
                        Title: <?= $disc["disc_title"] ?>
                    </div>
                    <div>
                        <?= $disc["artist_name"] ?>
                    </div>
                    <div>
                        <?= $disc["disc_year"] ?>
                    </div>
                </section>
        </div>
    </div>
    <div>
    <a href="update_form.php?id=<?= $disc["disc_id"] ?>" class="btn btn-primary">
        Mise a jour
    </a>
</div>
<div>
    <a href="delete_form.php?id=<?= $disc["disc_id"] ?>" class="btn btn-primary">
        Effacer
    </a>
</div>
    
<?php
require("footer.php");
?>