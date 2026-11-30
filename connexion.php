
<?php
include "inc/infos.php";
include "inc/menu.php";
include "inc/bdd.php";
?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <title>TechSolutions : espace salariés</title>
    <link rel="stylesheet" href="css/style.css">
</head>

<body>

    <h1>Espace salariés</h1>

    <p class="slogan">Connectez-vous avec votre identifiant</p>

    <form class="formulaire" action="verifier.php" method="post">
        <p>
            <label for="identifiant">Identifiant</label><br>
            <input type="text" id="identifiant" name="identifiant" required>
        </p>

        <p>
            <label for="mot_de_passe">Mot de passe</label><br>
            <input type="password" id="mot_de_passe" name="mot_de_passe" required>        </p>

        <p>
            <button type="submit">Se connecter</button>
        </p>
    </form>

    <footer id="pied">
        <?php echo $pied ?? "TechSolutions"; ?>
    </footer>

</body>
</html>
