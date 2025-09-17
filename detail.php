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
                        <img src="/pictures/<?= $disc["disc_picture"]?>" alt="">
                    </div>
                    <div class="bg-dark text-white p-2 rounded">
                        Title<?= $disc["disc_title"] ?>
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
    
<?php
    require("footer.php");
?>