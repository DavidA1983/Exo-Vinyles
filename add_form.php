<?php
require("connect.php");

// Requête pour récupérer les artistes
$sql = "SELECT artist_id, artist_name 
FROM artist 
ORDER BY artist_name ASC";
$requete = $db->query($sql);
$artists = $requete->fetchAll();

require("header.php");
?>



<h1>Ajouter un vinyle</h1>

<form action="add_script.php" method="POST" enctype="multipart/form-data">
    <!-- Title -->
    <label for="title" class="form-label">Title</label>
    <input type="text" id="title" name="title" class="form-control border w-50" placeholder="Enter title"><br>

    <!-- Artist -->
    <label for="artist" class="form-label">Artist</label>
    <select id="artist" name="artist" class="form-select w-50">
        <option selected disabled>-- Sélectionner l'artiste --</option>
        <?php foreach ($artists as $row): ?>
            <option value="<?= $row["artist_id"] ?>"> 
                <?= $row["artist_name"] ?>
            </option>
        <?php endforeach; ?>
    </select><br>

    <!-- Year -->
    <label for="year" class="form-label">Year</label>
    <input type="text" id="year" name="year" class="form-control border w-50" placeholder="Enter year"><br>

    <!-- Genre -->
    <label for="genre" class="form-label">Genre</label>
    <input type="text" id="genre" name="genre" class="form-control border w-50" placeholder="Enter genre"><br>

    <!-- Label -->
    <label for="label" class="form-label">Label</label>
    <input type="text" id="label" name="label" class="form-control border w-50" placeholder="Enter label"><br>

    <!-- Price -->
    <label for="price" class="form-label">Price</label>
    <input type="text" id="price" name="price" class="form-control border w-50" placeholder="Enter price"><br>

    <!-- Picture -->
    <label for="picture" class="form-label">Picture</label><br>
    <input type="file" id="picture" name="picture" class="form-control w-50"><br><br>

    <!-- Boutons -->
    <button type="submit" class="btn btn-primary">Ajouter</button>
    <a href="index.php" class="btn btn-secondary">Retour</a>
</form>


<?php
require("footer.php");
?>