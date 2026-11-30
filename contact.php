
<?php include "inc/infos.php"; ?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="utf-8">
    <title>TechSolutions : contact</title>
    <link rel="stylesheet" href="css/style.css">
</head>

<body>

    <?php include "inc/menu.php"; ?>

    <h1>Contact</h1>

    <p class="slogan">Une question ? Appelez-nous</p>

    <h2>Nos coordonnées</h2>

    <p><strong>Téléphone :</strong> <?php echo $telephone; ?></p>

    <p><strong>Adresse :</strong> <?php echo $adresse; ?></p>

    <h2>Nos horaires</h2>

    <table>
        <tr>
            <th>Jours</th>
            <th>Horaires</th>
        </tr>

        <tr>
            <td>Du lundi au vendredi</td>
            <td>8 h 30 - 18 h</td>
        </tr>

        <tr>
            <td>Samedi</td>
            <td>9 h - 12 h</td>
        </tr>
    </table>

    <?php include "inc/pied.php"; ?>

</body>

</html>
