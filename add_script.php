<?php
require("connect.php");

$title= $_POST["title"];
$artist= $_POST["artist"];
$year= $_POST["year"];
$genre= $_POST["genre"];
$label= $_POST["label"];
$price= $_POST["price"];


$sql = "
INSERT *
FROM artist ";
$requete = $db->query($sql);
$artists = $requete->fetchAll();

require("header.php");
header("Location: index.php");
?>
