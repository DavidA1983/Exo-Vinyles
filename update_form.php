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