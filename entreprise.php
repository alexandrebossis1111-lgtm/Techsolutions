

<?php
include "inc/infos.php";

require "inc/bdd.php";

$requete = $pdo->query("SELECT prenom, nom, service FROM utilisateurs ORDER BY nom");
$equipe = $requete->fetchAll();
?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <title>TechSolutions : entreprise</title>
    <link rel="stylesheet" href="css/style.css">
</head>

<body>

    <?php include "inc/menu.php"; ?>

    <h1>Notre entreprise</h1>

    <p class="slogan">Découvrez TechSolutions et son équipe</p>

    <h2>Présentation de l'entreprise</h2>

    <p>
        TechSolutions est une entreprise spécialisée
        dans les services informatiques.
        Elle accompagne ses clients dans leurs
        projets numériques et propose des
        solutions adaptées à leurs besoins.
    </p>

    <h2>Notre équipe</h2>

    <p>Voici les salariés de notre entreprise :</p>

    <ul>
        <?php foreach ($equipe as $salarie) { ?>
            <li>
                <?php
                echo htmlspecialchars($salarie["prenom"]) . " "
                   . htmlspecialchars($salarie["nom"]) . ", "
                   . htmlspecialchars($salarie["service"]);
                ?>
            </li>
        <?php } ?>
    </ul>

    <?php include "inc/pied.php"; ?>

</body>
</html>
