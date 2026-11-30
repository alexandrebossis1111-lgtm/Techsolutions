<?php
    <?php if ($_SESSION["role"] == "admin") { ?>
      <p><a href="utilisateurs.php">Gérer les utilisateurs</a></p>
    <?php } ?>
session_start();
session_destroy();
header("Location: index.php");
exit;