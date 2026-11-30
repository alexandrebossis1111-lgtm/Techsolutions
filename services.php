
<?php
include "inc/infos.php";

$essentiel = 60;
$serenite = 150;
$premium = 290;
$tva = 20;
?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="utf-8">
    <title>TechSolutions : nos services</title>
    <link rel="stylesheet" href="css/style.css">
</head>

<body>

    <?php include "inc/menu.php"; ?>

    <h1>Nos services</h1>

    <p class="slogan">Tout ce dont votre entreprise a besoin</p>

    <h2>Ce que nous faisons</h2>

    <ul>
        <li>La maintenance des postes de travail.</li>
        <li>L'installation et le suivi des réseaux.</li>
        <li>La sauvegarde des données.</li>
        <li>L'assistance aux utilisateurs par téléphone.</li>
    </ul>

    <h2>Nos formules</h2>

    <table>
        <tr>
            <th>Formule</th>
            <th>Ce qui est compris</th>
            <th>Tarif HT</th>
            <th>Tarif TTC</th>
        </tr>

        <tr>
            <td>Essentiel</td>
            <td>Intervention à la demande, prix de l'heure</td>
            <td><?php echo $essentiel; ?> euros</td>
            <td><?php echo $essentiel * (100 + $tva) / 100; ?> euros</td>
        </tr>

        <tr>
            <td>Sérénité</td>
            <td>Maintenance et sauvegarde, par mois</td>
            <td><?php echo $serenite; ?> euros</td>
            <td><?php echo $serenite * (100 + $tva) / 100; ?> euros</td>
        </tr>

        <tr>
            <td>Premium</td>
            <td>Tout compris, assistance illimitée, par mois</td>
            <td><?php echo $premium; ?> euros</td>
            <td><?php echo $premium * (100 + $tva) / 100; ?> euros</td>
        </tr>
    </table>

    <p>TVA au taux de <?php echo $tva; ?> %.</p>

    <?php include "inc/pied.php"; ?>

</body>

</html>
