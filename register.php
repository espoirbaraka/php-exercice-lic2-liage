<?php
include("./include/conn.php");
function validate($chaine){
    return trim(htmlspecialchars($chaine));
}
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nom = $_POST["nom"];
    $postnom = validate($_POST["postnom"]);
    $age = validate($_POST["age"]);

    $insertEtudiant = $bd->prepare("INSERT INTO tbl_etudiant(nom, postnom, age) VALUES(?, ?, ?)");
    $insertEtudiant->execute([$nom, $postnom, $age]);
}
header("Location: etudiant.php");